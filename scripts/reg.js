
function sendReg(){

   let login = document.querySelector('input[name="login"]');
   let password = document.querySelector('input[name="password"]');
   let email = document.querySelector('input[name="email"]');
   
   let params = new URLSearchParams(); 
   params.set('login', login.value);
   params.set('password', password.value);
   params.set('email', email.value);

   login.value=""
   password.value="";
   email.value="";
   fetch('http://localhost/site/php/reg.php', {
      method: 'POST',
      body: params
   }).then(
      response => {
         return response.text();
      }
   ).then(
      text => {
         alert(text);
         if(text=="Регистрация успешна"){
            window.location.href = 'http://localhost/site/pages/aut.html';
         }
      }
    );

 }