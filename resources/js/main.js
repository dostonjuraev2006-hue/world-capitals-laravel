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