const fs = require("fs");
const path = require("path");

const dirPath = path.join(__dirname, "files", "ww22ww");

// if (!fs.existsSync(dirPath)) {
//   fs.mkdir(dirPath, (err) => {
//     if (err) {
//       console.error("Błąd tworzenia katalogu:", err.message);
//       return;
//     }

//     console.log("jest");
//   });
// }

// if (fs.existsSync(dirPath)) {
//   fs.rmdir(dirPath, (err) => {
//     if (err) {
//       console.error("Błąd usuwania katalogu:", err.message);
//       return;
//     }

//     console.log("nie ma ");
//   });
// }

// if (!fs.existsSync(dirPath)) {
//   fs.mkdir(dirPath, (err) => {
//     if (err) {
//       console.error("Błąd tworzenia katalogu:", err.message);
//       return;
//     }

//     console.log("jest");

    // fs.rm(dirPath, { recursive: true, force: true }, (err) => {
    //   if (err) {
    //     console.error("Błąd usuwania katalogu:", err.message);
    //     return;
    //   }

    //   console.log("nie ma ");
//     // });
//   });
// }

fs.readdir(__dirname, (err, files) => {
  if (err) {
    console.error("Błąd odczytu katalogu:", err.message);
    return;
  }

  console.log("lista", files);
});

fs.readdir(__dirname, (err, files) => {
  if (err) {
    console.error("Błąd odczytu katalogu:", err.message);
    return;
  }

  console.log("lista 1  - ", files);

  fs.mkdir(dirPath, (err) => {
    if (err) {
      console.error("Błąd tworzenia katalogu:", err.message);
      return;
    }

    console.log("dodany");

    fs.readdir(__dirname, (err, files) => {
      if (err) {
        console.error("Błąd odczytu katalogu:", err.message);
        return;
      }

      console.log("lista 2  - ", files);
    });
  });
});
