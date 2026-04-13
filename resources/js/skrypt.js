const wyswietl=document.getElementById("checkDefault1");
wyswietl.addEventListener("change", ()=>{
    if (wyswietl.checked){
        const div=document.createElement("div");
        if (document.getElementById("nowy")){
            return;
        }
        const tabela=document.getElementById("jd");
        div.id="nowy";
        div.className="col-sm-2"
        div.innerHTML=`
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                <label class="form-check-label" for="checkDefault">
                Chodzę na siłownie
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="checkDefault1">
                <label class="form-check-label" for="checkDefault">
                Ćwicze w domu
                </label>
            </div>
        `;
        tabela.appendChild(div);
}
});