// app.js
document.addEventListener("DOMContentLoaded", function () {
    const showBtn = document.getElementById("showPass");
    const pwd = document.getElementById("password");
    const form = document.getElementById("loginForm");
    const submitBtn = document.getElementById("submitBtn");
    const demoBtn = document.getElementById("demoUsersBtn");

    showBtn.addEventListener("click", function () {
        if (pwd.type === "password") {
            pwd.type = "text";
            showBtn.textContent = "Hide";
        } else {
            pwd.type = "password";
            showBtn.textContent = "Show";
        }
    });

    form.addEventListener("submit", function (e) {

        submitBtn.disabled = true;
        submitBtn.textContent = "Signing in...";
    });

    demoBtn.addEventListener("click", function () {
        
        const users = [
            { u: "suthar_dishant", p: "ethical_hacker@08##_A1" },

        ];
        const pick = users[Math.floor(Math.random() * users.length)];
        document.getElementById("username").value = pick.u;
        document.getElementById("password").value = pick.p;
        
        submitBtn.classList.add("flash");
        setTimeout(() => submitBtn.classList.remove("flash"), 500);
    });
});
