function testMain() {
    let mainNav=document.querySelector("#mainNav")
    console.log("Страница прогрузилась");
    console.log(localStorage.getItem("login"));
    if(localStorage.getItem("login")=='true'){
        console.log("Вы авторизованы")
        document.querySelector("body").style.backgroundColor="royalblue";
        mainNav.innerHTML=`
        <li>
            <a href="pages/testbd.html">Страница теста API и BD</a>
        </li>
        <li>
            <a href="pages/libr.html">Библиотека</a>
        </li>
        <li>
            <a href=""><span onclick="logFalse()">Разлогиниться</span></a>
        </li>
    `
    }else{
        console.log("NOT авторизованы")
        document.querySelector("body").style.backgroundColor="bisque";
        mainNav.innerHTML=`
        <li>
            <a href="pages/testbd.html">Страница теста API и BD</a>
        </li>
        <li>
            <a href="pages/reg.html">Тест регистрации</a>
        </li>
        <li>
            <a href="pages/aut.html">Тест аторизации</a>
        </li>
    `
    }
    
    
}
function logTrue(){
    localStorage.setItem("login",true)
    console.log("Авторизовались");
    window.location.reload();
}
function logFalse(){
    localStorage.setItem("login",false)
    console.log("Вышли");
    window.location.reload();
}