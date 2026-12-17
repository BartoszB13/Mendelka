const express = require("express");
const app = express();
const PORT = 3000;
const fs = require("fs");
const { create } = require("express-handlebars");
const path = require("path");

app.use(express.static("static"));

const hbs = create({
  defaultLayout: "main.hbs", // Domyślny layout: views/layouts/main.hbs
  extname: ".hbs", // rozszerzenie plików szablonów
});

app.engine(".hbs", hbs.engine); // określenie silnika szablonów
app.set("view engine", ".hbs");
app.set("views", path.join(__dirname, "views")); // ustalamy katalog views

const filePath = path.join(__dirname, "files", "file01.txt");

const filepath2 = path.join(__dirname, "files", "file02.txt");

const filepath3 = path.join(__dirname, "files", "file03.txt");

// //---------- Tworzenie Pliku -----

// fs.writeFile(filePath, "KEEKKEKEKKEKEKKEKE", (err) => {
//   if (err) {
//     console.error("Błąd zapisu pliku:", err.message);
//     return;
//   }

//   console.log("plik utworzony");
// });

// fs.readFile(filePath, "utf8", (err, data) => {
//   if (err) {
//     console.error("Błąd odczytu pliku:", err.message);
//     return;
//   }

//   console.log(data);
// });
// // --------- Czytanie Pliku -----

// fs.writeFile(filepath2, "tekst do wpisania", (err) => {
//   if (err) {
//     console.error("Błąd zapisu pliku:", err.message);
//     return;
//   }

//   console.log("plik nadpisany");

//   fs.appendFile(filepath2, "\n\n tekst do dopisania", (err) => {
//     if (err) {
//       console.error("Błąd dopisywania do pliku:", err.message);
//       return;
//     }

//     console.log("dopisano do pliku");
//   });
// });

// if (fs.existsSync(filePath)) {
//   console.log("plik istnieje");
// } else {
//   console.log("plik nie istnieje");
// }

// fs.unlink(filePath, (err) => {
//   if (err) {
//     console.error("Błąd usuwania pliku:", err.message);
//     return;
//   }

//   console.log("czas 1: " + new Date().getMilliseconds());
// });

// fs.writeFile(filepath3, "tekst do zapisania", (err) => {
//   if (err) {
//     console.error("Błąd zapisu pliku:", err.message);
//     return;
//   }

//   console.log("plik utworzony - czas 1: " + new Date().getMilliseconds());

//   fs.appendFile(filepath3, "\n\ntekst do dopisania", (err) => {
//     if (err) {
//       console.error("Błąd dopisywania do pliku:", err.message);
//       return;
//     }

//     console.log("plik zmodyfikowany - czas 2: " + new Date().getMilliseconds());
//   });
// });
app.get("/", function (req, res) {
  res.render("index01.hbs");
});

app.get("/addDirectory", function (req, res) {
  let DirectoryName = req.query.newDirectoryName;
  let folderPath = path.join(__dirname, "files", DirectoryName);
  fs.mkdir(folderPath, function (err) {
    if (err) {
      console.error("Błąd tworzenia katalogu:", err.message);
      return;
    }
    res.redirect("/");
  });
});

app.get("/addText", function (req, res) {
  let TextFileName = req.query.newTextName;
  let TextFilePath = path.join(__dirname, "files", TextFileName);
  fs.writeFile(TextFilePath, "KEEKKEKEKKEKEKKEKE", function (err) {
    if (err) {
      console.error("Błąd tworzenia pliku tekstowego:", err.message);
      return;
    }
    res.redirect("/");
  });
});

app.get("/removeFolder", function (req, res) {});
app.get("/removeFile", function (req, res) {});
app.post("/uploadFile", function (req, res) {});

app.listen(PORT, function () {
  console.log("start serwera na porcie " + PORT);
});
