document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.getElementById('menuToggle');
    const categoryList = document.getElementById('categoryList');
    
    menuToggle.addEventListener('click', function () {
      if (categoryList.style.display === 'flex') {
        categoryList.style.display = 'none';
      } else {
        categoryList.style.display = 'flex';
      }
    });
  });