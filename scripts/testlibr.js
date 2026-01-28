function testLibr() {
    console.log("Страница прогрузилась");
    console.log(localStorage.getItem("login"));
    if(localStorage.getItem("login")=='true'){
        console.log("Вы авторизованы")
        document.querySelector("body").style.backgroundColor="royalblue";
        document.querySelector(".mainBlock").innerHTML="Вот список ваших Игор";
       
    }else{
        console.log("NOT авторизованы")
        document.querySelector("body").style.backgroundColor="bisque";
        document.querySelector(".mainBlock").innerHTML="Вы не авторизованы";
    }
}