<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use App\Models\Capital;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CapitalController extends Controller
{
    // Список всех столиц
    public function index()
    {
        $capitals = Capital::orderBy('id')->get();
        return view('capitals.index', compact('capitals'));
    }

    // Страница с формой добавления
    public function create()
    {
        return view('capitals.create');
    }

    // Сохранение новой столицы
    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->saveImage($request->file('image'));
        }

        Capital::create($data);

        return redirect()->route('capitals.index')
            ->with('success', 'Столица добавлена');
    }

    // Подробная страница
    public function show(Capital $capital)
    {
        return view('capitals.show', compact('capital'));
    }

    // Страница редактирования
    public function edit(Capital $capital)
    {
        return view('capitals.edit', compact('capital'));
    }

    // Сохранение изменений
    public function update(Request $request, Capital $capital)
    {
        $data = $this->validated($request, $capital);

        if ($request->hasFile('image')) {
            if ($capital->image) {
                Storage::disk('public')->delete($capital->image);
            }

            $data['image'] = $this->saveImage($request->file('image'));
        }

        $capital->update($data);

        return redirect()->route('capitals.index')
            ->with('success', 'Изменения сохранены');
    }

    // Удаление столицы
    public function destroy(Capital $capital)
    {
        $capital->delete();

        return redirect()->route('capitals.index')
            ->with('success', 'Столица удалена');
    }

    // Каталог столиц мира для поиска
    
public function catalog()
{
    $path = public_path('data/capitals.json');

    if (!file_exists($path)) {
        return response()->json([
            'error' => 'Файл каталога не найден'
        ], 500);
    }

    $capitals = json_decode(file_get_contents($path), true);

    return response()->json($capitals ?? []);
}

    // Правила валидации для store и update
    private function validated(Request $request, ?Capital $capital = null): array
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('capitals', 'name')
                    ->whereNull('deleted_at')
                    ->ignore($capital?->id),
            ],
            'country' => 'required|string|max:255',
            'country_code' => 'required|alpha|size:2',
            'population' => 'required|numeric|min:0.1|max:100',
            'description' => 'required|string|max:1000',
            'founded_at' => 'nullable|date|before_or_equal:today',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }

    // Сохранение картинки с изменением размера
    private function saveImage($file, int $width = 960, int $height = 900): string
    {
        $src = match ($file->getMimeType()) {
            'image/jpeg' => imagecreatefromjpeg($file->getRealPath()),
            'image/png'  => imagecreatefrompng($file->getRealPath()),
            'image/webp' => imagecreatefromwebp($file->getRealPath()),
            default => throw new \RuntimeException('Неподдерживаемый формат изображения'),
        };

        $srcW = imagesx($src);
        $srcH = imagesy($src);

        // Масштабирование и обрезка по центру
        $scale = max($width / $srcW, $height / $srcH);
        $cropW = min($srcW, (int) round($width / $scale));
        $cropH = min($srcH, (int) round($height / $scale));
        $cropX = (int) floor(($srcW - $cropW) / 2);
        $cropY = (int) floor(($srcH - $cropH) / 2);

        $dst = imagecreatetruecolor($width, $height);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));

        imagecopyresampled(
            $dst,
            $src,
            0,
            0,
            $cropX,
            $cropY,
            $width,
            $height,
            $cropW,
            $cropH
        );

        // Сохранение изображения в формате JPEG
        ob_start();
        imagejpeg($dst, null, 85);
        $data = ob_get_clean();

        $path = 'capitals/' . uniqid() . '.jpg';
        Storage::disk('public')->put($path, $data);

        imagedestroy($src);
        imagedestroy($dst);

        return $path;
    }
}
