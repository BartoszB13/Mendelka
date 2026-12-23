const fs = require("fs");
const path = require("path");

let dirPath = path.join(__dirname, "files");

fs.readdir(dirPath, (err, files) => {
  if (err) {
    console.error("błąd odczytu katalogu:", err.message);
    return;
  }

  files.forEach((file) => {
    let dirPath = path.join(__dirname, "files", file);
    fs.lstat(dirPath, (err, stats) => {
      if (err) {
        console.error("błąd odczytu statystyk:", err.message);
        return;
      }

      console.log(file, stats.isDirectory());
    });
  });
});
