export function createFoodItem() {
  document.getElementById('image')?.addEventListener('change', (e) => {
    const file = e.target.files[0];
    const preview = document.getElementById('preview');
    if (file) {
      preview.src = URL.createObjectURL(file);
      preview.style.display = 'block';
    } else {
      preview.style.display = 'none';
    }
  });
}