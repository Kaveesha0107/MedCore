const headerdropdown = document.getElementById('dropdown');
const menu = document.getElementById('menu');

headerdropdown.addEventListener('click', function () {
    menu.classList.toggle('show');
});


function validatePassword() {
  var password = document.getElementById("pwd").value;
  var confirmPassword = document.getElementById("cpwd").value;

  if (password !== confirmPassword) {
    alert("Passwords do not match!");
    return false; 
  }
  return true; 
  }

  
document.getElementById("form").addEventListener("submit", function(event) {
  if (!validatePassword()) {
    event.preventDefault(); 
  }
});