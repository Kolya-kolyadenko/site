function logIn(){
   console.log(sessionStorage)
   let login = document.querySelector('input[name="login"]');
   let password = document.querySelector('input[name="password"]');
   
   let params = new URLSearchParams(); 
   params.set('login', login.value);
   params.set('password', password.value);

   login.value=""
   password.value="";
   fetch('http://localhost/site/php/aut.php', {
      method: 'POST',
      body: params
   }).then(
      response => {
         return response.text();
      }
   ).then(
      text => {
         alert(text);
         if(text=="Авторизация успешна"){
            localStorage.setItem("login",true)
            window.location.href = 'http://localhost/site/index.html';
         }
      }
    );

 }