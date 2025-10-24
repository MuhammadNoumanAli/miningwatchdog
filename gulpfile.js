const {src, dest, watch} = require('gulp');
const sass = require('gulp-sass')(require('sass'));
sass.compiler = require('node-sass');
const autoprefixer = require('gulp-autoprefixer');



function css() {
    return src('./application/views/scss/*.scss')
        .pipe(sass())
        .pipe(autoprefixer())
        .pipe(dest('./application/views/css'));
}

// Watch files
function watchFiles() {
    watch(['./application/views/scss'], css);
}

exports.default = css;
exports.watch = watchFiles;