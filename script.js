let show = true;
const menuContent = document.querySelector('.content');
const menuToggle = menuContent.querySelector('.menu-toggle');

menuToggle.addEventListener('click', () => {

    menuContent.classList.toggle('on', show);
    show = !show;
});





 const firstSection = document.querySelector('.first-section');
  let currentBackground = '_imagens/_fundo.jpg';
  const otherBackground = '_imagens/_fundotransi.jpg';

  setInterval(() => {
    if (currentBackground === '_imagens/_fundo.jpg') {
      firstSection.style.backgroundImage = `linear-gradient(rgba(29, 29, 29, 0.8), rgba(29, 29, 29, 0.8)), url(${otherBackground})`;
      currentBackground = otherBackground;
    } else {
      firstSection.style.backgroundImage = `linear-gradient(rgba(29, 29, 29, 0.8), rgba(29, 29, 29, 0.8)), url(${'_imagens/_fundo.jpg'})`;
      currentBackground = '_imagens/_fundo.jpg';
    }
  }, 4000); // Troca a imagem a cada 4 segundos



  