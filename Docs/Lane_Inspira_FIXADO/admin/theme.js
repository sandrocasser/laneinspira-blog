(function(){
  const root = document.documentElement;

  const theme = localStorage.getItem("theme") || "light";
  const accent = localStorage.getItem("accent") || "terracota";

  root.setAttribute("data-theme", theme);
  root.setAttribute("data-accent", accent);

  window.setTheme = (t) => {
    root.setAttribute("data-theme", t);
    localStorage.setItem("theme", t);
  };

  window.setAccent = (a) => {
    root.setAttribute("data-accent", a);
    localStorage.setItem("accent", a);
  };
})();
