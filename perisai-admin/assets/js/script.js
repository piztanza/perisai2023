const openSidebar = document.querySelector('[data-sidebar="button-open"]');
const closeSidebar = document.querySelector('[data-sidebar="button-close"]');
const sidebar = document.querySelector('[data-sidebar="sidebar"]');

openSidebar.addEventListener('click', function() {
  sidebar.classList.add('active');
})

closeSidebar.addEventListener('click', function() {
  sidebar.classList.remove('active');
})

// untuk mengatur edit data

// const buttonEdit = document.querySelectorAll('[data-edit="button-edit"]');
// const name = document.querySelectorAll('[data-edit="edit-name"]');
// const phone = document.querySelectorAll('[data-edit="edit-phone"]');
// const instansi = document.querySelectorAll('[data-edit="edit-instansi"]');
// const status = document.querySelectorAll('[data-edit="edit-status"]');
// const handleId = document.querySelectorAll('[data-edit="edit-id"]');
// const backgroundTr = document.querySelectorAll('tbody > tr');

// buttonEdit.forEach(function(value, index) {
//   value.addEventListener('click',function() {
//     if(name[index].hasAttribute('disabled') || 
//       phone[index].hasAttribute('disabled') || 
//       instansi[index].hasAttribute('disabled') || 
//       status[index].hasAttribute('disabled') ||
//       handleId[index].hasAttribute('disabled')) {

//       name[index].removeAttribute('disabled');
//       phone[index].removeAttribute('disabled');
//       instansi[index].removeAttribute('disabled');
//       status[index].removeAttribute('disabled');
//       handleId[index].removeAttribute('disabled');

//       backgroundTr[index].style.setProperty('--bs-table-bg', '#00525690');
//       backgroundTr[index].style.setProperty('--bs-table-hover-bg', '#00525690');
//     } else {
//       name[index].setAttribute('disabled', 'disabled');
//       phone[index].setAttribute('disabled', 'disabled');
//       instansi[index].setAttribute('disabled', 'disabled');
//       status[index].setAttribute('disabled', 'disabled');
//       handleId[index].setAttribute('disabled', 'disabled');

//       backgroundTr[index].style.setProperty('--bs-table-bg', 'initial');
//       backgroundTr[index].style.setProperty('--bs-table-hover-bg', 'initial');
//     }
//   });
// });

// get all checkbox to make them checked

// const coreCheckbox = document.querySelector('[data-checkbox="core-checkbox"]');
// const checkboxes = document.querySelectorAll('[data-checkbox="main-checkbox"]');
// const printCheckboxes = document.querySelectorAll('[data-checkbox="print-checkbox"]');

// coreCheckbox.addEventListener('click', function(e) {
//   if(e.target.checked) {
//     checkboxes.forEach(function(checkbox) {
//       checkbox.checked = true;
//     });
//     printCheckboxes.forEach(function(checkbox) {
//       checkbox.checked = true;
//     });
//   } else {
//     printCheckboxes.forEach(function(checkbox) {
//       checkbox.checked = false;
//     });
//     checkboxes.forEach(function(checkbox) {
//       checkbox.checked = false;
//     });
//   }
// });

// // mengakali agar menggabungkan value dari form yang berbeda
// checkboxes.forEach(function(siblings, i) {
//   siblings.addEventListener('click', function() {
//     if(siblings.checked === true) {
//       printCheckboxes[i].checked = true;
//       console.log(siblings.checked)
//     } else {
//       printCheckboxes[i].checked = false;
//       console.log(siblings.checked)
//     }
//   })
// })

// const radios = document.querySelectorAll('[data-selected="choose-selected"]');
// const openSelectAllUsers = document.querySelector('[data-selected="choose-name"]');
// const openSelectCore = document.querySelector('[data-checkbox="choose-all"]');
// const openSelectCheckboxes = document.querySelectorAll('[data-checkbox="choose-checkbox"]');

// // handle jika user memilih kategori salah satu radio button
// // maka core checkbox, parent dan child checkbox bisa digunakan
// radios.forEach(function(radio) {
//   radio.addEventListener('change', function(e) {
//     if(e.target.checked){
//       // openSelectAllUsers.setAttribute('disabled', 'disabled');
//       openSelectAllUsers.checked = false;
      
//       openSelectCore.setAttribute('disabled', 'disabled');
//       openSelectCore.checked = false;

//       openSelectCheckboxes.forEach(function(cb) {
//         cb.setAttribute('disabled', 'disabled');
//       });
//       openSelectCheckboxes.forEach(function(checkbox) {
//         checkbox.checked = false;
//       });
//     }
//   })
// })

// // handle jika user memilih kategori "Send by Name" core checkbox dicentang
// // maka parent dan child checkbox bisa digunakan
// openSelectAllUsers.addEventListener('click', function(e){
//   if(e.target.checked){
//     openSelectCore.removeAttribute('disabled')
//     openSelectCheckboxes.forEach(function(cb) {
//       cb.removeAttribute('disabled');
//     });
//     radios.forEach(function(radio) {
//       // radio.setAttribute('disabled', 'disabled');
//       radio.checked = false;
//     });
//   } else {
//     openSelectCore.setAttribute('disabled', 'disabled');
//     openSelectCheckboxes.forEach(function(cb) {
//       cb.setAttribute('disabled', 'disabled');
//     });
//   }
// });

// // handle parent checkbox jika ingin semua checkbox dicentang 
// openSelectCore.addEventListener('click', function(e){
//   if(e.target.checked){
//     openSelectCheckboxes.forEach(function(checkbox) {
//       checkbox.checked = true;
//     });
//   } else {
//     openSelectCheckboxes.forEach(function(checkbox) {
//       checkbox.checked = false;
//     });
//   }
// });