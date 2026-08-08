/** @type {import('tailwindcss').Config} */
module.exports = {
  prefix: 'g5-',
  content: [
    "./*.php", 
    "./**/*.php",    
    "./*.js", 
    "./**/*.js",
    "./*.ts", 
    "./**/*.ts",
    // "./*.html", 
    // "./**/*.html",

  ],
  theme: {
    extend: {},
  },
  plugins: [],
  safelist: ['g5-text-white',]
}

