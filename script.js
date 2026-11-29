// Confirmação antes de excluir
document.querySelectorAll('form[data-confirma]').forEach(f => {
  f.addEventListener('submit', e => {
    if (!confirm(f.dataset.confirma)) e.preventDefault();
  });
});

// Esconde o alerta depois de 3 segundos
const alerta = document.querySelector('.alerta');
if (alerta) setTimeout(() => alerta.style.display = 'none', 3000);