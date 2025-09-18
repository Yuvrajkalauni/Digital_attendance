side1 = document.getElementById('side-1');
side2 = document.getElementById('side-2');

const urlstring = window.location.href;

if (urlstring.includes('/Admin/Faculties/faculties')){
    side1.style.backgroundColor = '#0078d4';
    side2.style.backgroundColor = '';
}

if (urlstring.includes('/Admin/Faculties/deleted_faculties')){
    side1.style.backgroundColor = '';
    side2.style.backgroundColor = '#0078d4';
}