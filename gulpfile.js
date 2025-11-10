const gulp = require("gulp");
const yargs = require("yargs");
const dartSass = require("sass");
const gulpSass = require("gulp-sass")(dartSass);
const uglify = require("gulp-uglify");
const cleanCSS = require("gulp-clean-css");
const gulpif = require("gulp-if");
const sourcemaps = require("gulp-sourcemaps");
const del = require("del");
const browserSync = require("browser-sync").create();
const zip = require("gulp-zip");
const replace = require("gulp-replace");
const info = require("./package.json");

const PRODUCTION = yargs.argv.prod;
const NOSOURCE = yargs.argv.nosours;

const paths = {
  styles: {
    src: ["src/sass/app.scss"],
    dest: "assets/css",
  },
  scripts: {
    src: "src/js/**/*.js", // Source for JS files
    dest: "assets/js", // Destination for copied JS files
  },
  images: {
    src: "assets/images/**/*.{jpg,jpeg,png,svg,gif}",
    // dest: 'assets/images'
  },
  other: {
    src: ["assets/fonts/*"],
    dest: "assets/fonts/",
  },
  package: {
    src: [
      "**/*",
      "!.vscode",
      "!node_modules{,/**}",
      "!package{,/**}",
      "!documentaion{,/**}",
      "!assets{,/css/app.css.map}",
      "!assets{,/css/woocommerce.css.map}",
      "!assets{,/css/woocommerce.css}",
      "!assets{,/css/app-rtl.css.map}",
      "!src{,/**}",
      "!.babelrc",
      "!.gitignore",
      "!gulpfile.js",
      "!woocommerce.css.map",
      "!app-rtl.css.map",
      "!package.json",
      "!package-lock.json",
    ],
    dest: "package",
  },
};

const serve = (done) => {
  browserSync.init({
    proxy: `${info.server}`,
  });
  done();
};

const reload = (done) => {
  browserSync.reload();
  done();
};

const clean = () =>
  del(["assets/css/app.css", "assets/css/app.css.map", "assets/js/app.js"]); // Clean JS files too

const styles = () => {
  return gulp
    .src(paths.styles.src)
    .pipe(gulpif(!PRODUCTION, sourcemaps.init()))
    .pipe(gulpSass({ outputStyle: "expanded" }).on("error", gulpSass.logError))
    .pipe(cleanCSS({ compatibility: "ie11" })) //Enable to minify
    .pipe(gulpif(PRODUCTION && !NOSOURCE, cleanCSS({ compatibility: "ie8" })))
    .pipe(gulpif(!PRODUCTION, sourcemaps.write(".")))
    .pipe(gulp.dest(paths.styles.dest))
    .pipe(browserSync.stream());
};

const scripts = () => {
  return gulp
    .src(paths.scripts.src) // Source for JS files
    .pipe(gulp.dest(paths.scripts.dest)); // Copy to destination
};

const watch = () => {
  gulp.watch("src/sass/**/*.scss", styles);
  gulp.watch("src/js/**/*.js", gulp.series(scripts, reload)); // Watch JS files
  gulp.watch("**/*.php", reload);
};

const compress = () => {
  return gulp
    .src(paths.package.src)
    .pipe(replace("_themename", info.name))
    .pipe(replace("_ThemeName", info.classprefix))
    .pipe(replace("_themeversion", info.themeversion))
    .pipe(replace("CONSTANT_", info.constant))
    .pipe(replace("_panelslug", info.theme_panel_slug)) // Also change this slug on plugins
    .pipe(replace("_panelsubslug_", info.sub_panel_slug)) // Also change this slug on plugins
    .pipe(zip(`${info.name}.zip`))
    .pipe(gulp.dest(paths.package.dest))
    .on("end", () => {
      console.log(
        `Zip file created: ${info.name}.zip in ${paths.package.dest}`
      );
    });
};

const dev = gulp.series(clean, gulp.parallel(styles, scripts), serve, watch); // Include scripts in dev
const build = gulp.series(clean, gulp.parallel(styles, scripts)); // Include scripts in build
const bundle = gulp.series(build, compress);
module.exports = {
  dev,
  build,
  bundle,
  compress,
  default: dev,
};
