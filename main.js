document.addEventListener('DOMContentLoaded', function () {
  
  // Плавный скролл для якорей
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
        // Закрываем мобильное меню после клика
        const navbarCollapse = document.getElementById('mainNav');
        if (navbarCollapse && navbarCollapse.classList.contains('show')) {
          bootstrap.Collapse.getInstance(navbarCollapse).hide();
        }
      }
    });
  });

  // Обработка формы
  const bookingForm = document.getElementById('bookingForm');
  if (bookingForm) {
    bookingForm.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!this.checkValidity()) {
        e.stopPropagation();
        this.classList.add('was-validated');
        return;
      }
      
      // Скрываем форму, показываем сообщение
      this.classList.add('d-none');
      document.getElementById('successMessage').classList.remove('d-none');
    });
  }
});