// modeSwitch.addEventListener("click", () => {
//   body.classList.toggle("dark");

//   if (body.classList.contains("dark")) {
//     modeText.innerText = "Light Mode";
//   } else {
//     modeText.innerText = "Dark Mode";
//   }
// });

// <================================>
const body = document.querySelector("body"),
  sidebar = body.querySelector(".sidebar"),
  toggle = body.querySelector(".toggle"),
  searchBtn = body.querySelector(".search-box"),
  modeSwitch = body.querySelector(".toggle-switch"),
  modeText = body.querySelector(".mode-text");

toggle.addEventListener("click", () => {
  sidebar.classList.toggle("close");
});
searchBtn.addEventListener("click", () => {
  sidebar.classList.remove("close");
});

let span = document.querySelector(".up");
window.onscroll = function () {
  //console.log(this.scrollY);
  // if (this.scrollY >= 100){
  //   span.classList.add("show");
  // }else {
  //   span.classList.remove("show");
  // }
  this.scrollY >= 100
    ? span.classList.add("show")
    : span.classList.remove("show");
};
span.onclick = function () {
  window.scrollTo({
    top: 0,
    behavior: "smooth",
  });
};

function myFunction() {
  var moreText = document.getElementById("more");
  var btnText = document.getElementById("myBtn");

  if (moreText.style.display === "inline") {
    btnText.innerHTML = "أظهر المزيد";
    moreText.style.display = "none";
  } else {
    btnText.innerHTML = "أظهر اقل";
    moreText.style.display = "inline";
  }
}
