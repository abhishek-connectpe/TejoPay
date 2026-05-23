const sign_in_btn = document.querySelector("#sign-in-btn");
const sign_up_btn = document.querySelector("#sign-up-btn");
const verify_otp = document.querySelector("#Verify-otp");
const sign_up_form = document.querySelector(".sign-up-form");
const container = document.querySelector(".container");

sign_up_btn.addEventListener('click', () =>{
    container.classList.add("sign-up-mode");
    verify_otp.style.display = "none";
    sign_up_form.style.display="";
});

sign_in_btn.addEventListener('click', () =>{
    container.classList.remove("sign-up-mode");
    verify_otp.style.display = "none";
});




