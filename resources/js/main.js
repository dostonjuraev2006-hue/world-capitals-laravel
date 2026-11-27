import * as bootstrap from 'bootstrap';
import $ from 'jquery';


$(document).ready(() => {
  // 1. Popovers
  const popoverTriggerList = Array.from(document.querySelectorAll('[data-bs-toggle="popover"]'));
  popoverTriggerList.forEach(popoverTriggerEl => {
    new bootstrap.Popover(popoverTriggerEl, {
      container: 'body',
      trigger: 'hover'
    });
  });

  $('.js-toast-btn').on('click', function(e) {
  e.preventDefault();
  console.log('Клик сработал!'); // Если это появится в консоли, значит JS видит кнопку
  toast.show();
  });

  // 2. Исправленная логика Toast
  const toastEl = document.getElementById('liveToast');
  if (toastEl) {
    // Создаем экземпляр ОДИН РАЗ
    const toastInstance = new bootstrap.Toast(toastEl);

    // Вешаем событие на все кнопки с этим классом
    $('.js-toast-btn').on('click', function(e) {
      e.preventDefault();
      console.log('Кнопка нажата, показываю Toast...'); // Проверка в консоли
      toastInstance.show();
    });
  } else {
    console.error('Ошибка: Элемент с ID "liveToast" не найден в HTML!');
  }

  // 3. Твоя логика со стрелками (оставляем как была)
  const modals = Array.from(document.querySelectorAll('.modal'));
  let activeModalIndex = -1;

  modals.forEach((modalEl, index) => {
    modalEl.addEventListener('shown.bs.modal', () => { activeModalIndex = index; });
    modalEl.addEventListener('hidden.bs.modal', () => { if (activeModalIndex === index) activeModalIndex = -1; });
  });

  $(document).on('keydown', (e) => {
    if (activeModalIndex === -1) return;
    if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
      const currentModalEl = modals[activeModalIndex];
      const currentModalInstance = bootstrap.Modal.getInstance(currentModalEl);
      let nextIndex = e.key === 'ArrowRight' 
                      ? (activeModalIndex + 1) % modals.length 
                      : (activeModalIndex - 1 + modals.length) % modals.length;

      currentModalInstance.hide();
      $(currentModalEl).one('hidden.bs.modal', () => {
        const nextModalInstance = bootstrap.Modal.getOrCreateInstance(modals[nextIndex]);
        nextModalInstance.show();
      });
    }
  });
});


document.addEventListener('DOMContentLoaded', async () => {
    const nameInput = document.getElementById('name');
    const countryInput = document.getElementById('country');
    const codeInput = document.getElementById('country_code');
    const suggestions = document.getElementById('capital-suggestions');
    const populationInput = document.getElementById('population');

    // Проверяем, что нужные элементы существуют
    if (!nameInput || !countryInput || !codeInput || !suggestions) {
        return;
    }

    let capitals = [];
    let selectedCapital = null;

    // Сохраняем исходные значения для режима редактирования
    const original = {
        name: nameInput.value.trim(),
        country: countryInput.value.trim(),
        code: codeInput.value.trim()
    };

    // Загружаем каталог столиц из Laravel
    try {
        const response = await fetch(nameInput.dataset.catalogUrl);

        if (!response.ok) {
            throw new Error('Ошибка загрузки каталога');
        }

        capitals = await response.json();

        // Проверяем, есть ли текущая столица в каталоге
        selectedCapital = capitals.find(capital =>
            capital.name.toLowerCase() === original.name.toLowerCase() &&
            capital.country.toLowerCase() === original.country.toLowerCase() &&
            capital.country_code.toUpperCase() === original.code.toUpperCase()
        ) || null;

    } catch (error) {
        console.error('Ошибка:', error);
        suggestions.textContent = 'Не удалось загрузить список столиц.';
        return;
    }

    // Поиск по русским и английским названиям
nameInput.addEventListener('input', () => {
    const query = nameInput.value.trim().toLocaleLowerCase('ru');

    selectedCapital = null;

    countryInput.value = '';
    codeInput.value = '';

    suggestions.replaceChildren();

    if (query.length === 0) {
        return;
    }

    const results = capitals
        .filter(capital => {
            const fields = [
                capital.name,
                capital.name_ru,
                capital.country,
                capital.country_ru
            ];

            return fields.some(value =>
                (value || '').toLocaleLowerCase('ru').includes(query)
            );
        })
        .slice(0, 10);

    if (results.length === 0) {
        const empty = document.createElement('div');
        empty.className = 'suggestion-empty';
        empty.textContent = 'Столица не найдена';

        suggestions.appendChild(empty);
        return;
    }

    results.forEach(capital => {
        const item = document.createElement('button');

        item.type = 'button';
        item.className = 'suggestion-item';

        const capitalName = capital.name_ru || capital.name;
        const countryName = capital.country_ru || capital.country;

        item.textContent = `${capitalName} — ${countryName}`;

        item.addEventListener('click', () => {
    selectedCapital = capital;

    // Подставляем русские названия
    nameInput.value = capital.name_ru || capital.name;
    countryInput.value = capital.country_ru || capital.country;
    codeInput.value = capital.country_code;

    suggestions.replaceChildren();
});

        suggestions.appendChild(item);
    });
});

    // Закрываем список при клике вне поля
    document.addEventListener('click', event => {
        if (
            !nameInput.contains(event.target) &&
            !suggestions.contains(event.target)
        ) {
            suggestions.replaceChildren();
        }
    });

    // Проверяем выбор перед отправкой формы
    const form = nameInput.closest('form');

    if (form) {
        form.addEventListener('submit', event => {
            const unchangedOriginal =
                original.name !== '' &&
                nameInput.value.trim() === original.name &&
                countryInput.value.trim() === original.country &&
                codeInput.value.trim() === original.code;

            if (!selectedCapital && !unchangedOriginal) {
                event.preventDefault();

                alert('Пожалуйста, выберите столицу из предложенного списка.');

                nameInput.focus();
            }
        });
    }
});
