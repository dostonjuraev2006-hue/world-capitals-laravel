const fs = require('node:fs/promises');
const { CountriesAtlas } = require('@innovayse/geo-atlas');

const populationData = {
    'Moscow': 14.5,
    'Tokyo': 33.4,
    'London': 9.0,
    'Paris': 11.3,
    'Berlin': 3.8,
    'Madrid': 6.8,
    'Rome': 4.2,
    'Washington, D.C.': 5.3,
    'Beijing': 22.0,
    'Seoul': 9.5,
    'New Delhi': 30.0,
    'Abuja': 3.8,
    'Cairo': 22.6,
    'Ankara': 5.8,
    'Riga': 0.6
};

async function generateCatalog() {
    console.log('Загружаем список стран...');

    const countries = CountriesAtlas.getCountries();
    const result = [];

    for (const country of countries) {
        if (!country.capital || !country.iso2) continue;

        try {
            const states = await CountriesAtlas.getStatesAsync(country.iso2);
            const cities = (states || []).flatMap(state => state.cities || []);

            const capital = cities.find(city =>
                city.name?.trim().toLowerCase() ===
                country.capital.trim().toLowerCase()
            );

            result.push({
                name: country.capital,
                name_ru: capital?.translations?.ru
                    || capital?.native
                    || country.capital,

                country: country.name,
                country_ru: country.translations?.ru
                    || country.native
                    || country.name,

                country_code: country.iso2
            });

            console.log(`Готово: ${country.name}`);
        } catch (error) {
            console.log(`Пропущена страна: ${country.name} — ${error.message}`);
        }
    }

    result.sort((a, b) => a.name_ru.localeCompare(b.name_ru, 'ru'));

    await fs.writeFile(
        'public/data/capitals.json',
        JSON.stringify(result, null, 2),
        'utf8'
    );

    console.log('\nКаталог создан!');
    console.log(`Количество записей: ${result.length}`);
    console.log('Файл: public/data/capitals.json');
}

generateCatalog().catch(error => {
    console.error('Ошибка генерации:', error);
    process.exitCode = 1;
});
