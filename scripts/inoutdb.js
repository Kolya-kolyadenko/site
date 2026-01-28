function sendData(){
    let id = document.querySelector('input[name="id"]').value;
    let name = document.querySelector('input[name="name"]').value;
    let surname = document.querySelector('input[name="surname"]').value;
    let age = document.querySelector('input[name="age"]').value;

    let params = new URLSearchParams(); 
    params.set('id', id);
    params.set('name', name);
    params.set('surname', surname);
    params.set('age', age);

    fetch('http://localhost/site/php/fetchserver.php', {
       method: 'POST',
       body: params
    }).then(
       response => {
          return response.text();
       }
    ).then(
       text => {
          alert( text);
       }
    );
 }


function myAccept() {
    let acceptDiv=document.querySelector("#acceptDiv")
    fetch('http://localhost/site/php/getindb.php').then(
               response => {
                  return response.text();
               }
            ).then(
               text => {
                acceptDiv.innerHTML = text;
               }
            );
    }