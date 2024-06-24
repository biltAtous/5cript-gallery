/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./*.html",
    "./*.js",
    "./*.php", 
    "./**/*.html",
    "./**/*.js",
    "./**/*.php",
    "edit.php"
  ],
  theme: {
    colors:{
      green: '#17bc91',
    },
    extend: {},
  },
  plugins: [],
}

