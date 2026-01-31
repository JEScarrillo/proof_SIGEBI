const menuBtn = document.querySelector('.menu-btn');
const sidebar = document.querySelector('.sidebar');
const navItems = document.querySelectorAll('.nav-item');
const userBtn = document.getElementById("user-btn");
const userDropdown = document.getElementById("user-dropdown");

userBtn.addEventListener("click",(e) => {
  e.stopPropagation();
  userDropdown.style.display =
  userDropdown.style.display === "block" ? "none" : "block";
});

document.addEventListener("click",()=> {
  userDropdown.style.display ="none";
});

function closeSidebar() {
  const sidebar = document.querySelector('.sidebar');
  sidebar.classList.remove('open');

  // 👇 cerrar todos los submenús
  document.querySelectorAll('.nav-group.open')
    .forEach(group => group.classList.remove('open'));
}


// Botón hamburguesa abre / cierra
menuBtn.addEventListener('click', () => {
  sidebar.classList.toggle('open');
});

// Click en opciones del menú
document.querySelectorAll('.nav-item:not(.has-submenu)').forEach(link => {
  link.addEventListener('click', () => {
    document.querySelector('.nav-item.active')?.classList.remove('active');
    link.classList.add('active');

    if (window.innerWidth <= 768) {
      closeSidebar();
    }
  });
});


// Abrir / cerrar submenús
document.querySelectorAll('.has-submenu').forEach(btn => {
  btn.addEventListener('click', () => {
    const group = btn.closest('.nav-group');

    // modo acordeón (opcional)
    document.querySelectorAll('.nav-group.open').forEach(g => {
      if (g !== group) g.classList.remove('open');
    });

    group.classList.toggle('open');
  });
});

// Activar enlaces normales
document.querySelectorAll('.nav-item:not(.has-submenu)').forEach(link => {
  link.addEventListener('click', () => {
    document.querySelector('.nav-item.active')?.classList.remove('active');
    link.classList.add('active');

    if (window.innerWidth <= 768) {
      closeSidebar();
    }
  });
});

// Activar subitems
document.querySelectorAll('.nav-subitem').forEach(link => {
  link.addEventListener('click', () => {
    document.querySelector('.nav-subitem.active')?.classList.remove('active');
    link.classList.add('active');

    if (window.innerWidth <= 768) {
      closeSidebar();
    }
  });
});
