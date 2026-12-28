<?php
require_once('requirelogin.php');
require_once( __DIR__ . '/includes/CheckCurrentDayContent.php');
require_once(__DIR__ . '/includes/CheckDaysWithNote.php');

$timestamp = time();

$obecnyMiesiac = date('m', $timestamp);
$obecnyRok = date('Y', $timestamp);

$miesiac = isset($_POST['miesiac']) ? (int) $_POST['miesiac'] :  (int) $obecnyMiesiac;
$rok = isset($_POST['rok']) ? (int) $_POST['rok'] : (int) $obecnyRok;
if ($miesiac < 1 || $miesiac > 12) { $miesiac = (int) $obecnyMiesiac; }
if ($rok < (int) $obecnyRok || $rok > (int) $obecnyRok + 1) { $rok = (int) $obecnyRok; }
?>
<!doctype html>
<html lang="pl">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Planer</title>
    <style>
        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            
        }
        th {
            font-weight: 100;
        }
        th,td {
            border: 1px solid black;
            width: 40px;
            height: 40px;
        }

        table {
            margin-top: 1em;
        }

        button{
            text-decoration: none;
            color:black;
            width: 40px;
            height: 40px;
            border: none;
            background: none;
            text-align: center;
        }

        button.has-note {
            background: gold;
            border-radius: 50%;
        }

        button:hover {
            background: url("assets/kanya west.jpeg");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        td.today {
        background: green; 
}
    </style>
  </head>
  <body>
    <p>Zalogowano jako uzytkownik o mailu: <?php echo(htmlspecialchars($_SESSION['user_mail']))?></p>
    <form id="kalendarz-form" action="index.php" method="POST">
      <label for="miesiac">Miesiąc:</label>
      <select id="miesiac" name="miesiac" required>
        <option value="" disabled selected>Wybierz miesiąc</option>
        <?php 

        // Value Wybrane pod mktime

          $formatter = class_exists('IntlDateFormatter')
              ? new IntlDateFormatter('pl_PL', IntlDateFormatter::NONE, IntlDateFormatter::NONE, null, null, 'LLLL')
              : null;
          $nazwyMiesiecy = [];
          for ($m = 1; $m <= 12; $m++) {
              $nazwyMiesiecy[] = $formatter
                  ? mb_convert_case($formatter->format(mktime(0, 0, 0, $m, 1, 2000)), MB_CASE_TITLE, 'UTF-8')
                  : ['Styczeń', 'Luty', 'Marzec', 'Kwiecień', 'Maj', 'Czerwiec', 'Lipiec', 'Sierpień', 'Wrzesień', 'Październik', 'Listopad', 'Grudzień'][$m - 1];
          }

        foreach ($nazwyMiesiecy as $numer => $nazwa){
            $wartosc = $numer + 1;
           $zaznaczony = $miesiac === $wartosc ? 'selected' : '';
           echo "<option value=\"$wartosc\" $zaznaczony>$nazwa</option>";
        }
        ?>
      </select>

      <label for="rok">Rok:</label>
      <select id="rok" name="rok" required>
        <option value="" disabled selected>Wybierz rok</option>

        <!-- Value Wybrane pod mktime() -->

        <?php 
        $Lata = [(int) $obecnyRok, (int) $obecnyRok + 1];
         foreach ($Lata as $numer => $nazwa){
            $wartosc = $nazwa;
           $zaznaczony = $rok === $wartosc ? 'selected' : '';
           echo "<option value=\"$wartosc\" $zaznaczony>$nazwa</option>";
        }

        ?>
      </select>

      <button type="submit">Zatwierdź</button>
    </form>
    <form action='CheckDayContent.php' method='get'>
     <table>
            <tr>
                <th>
                    PN
             </th>
                <th>
                    WT
                </th>
                <th>
                    SR
                </th>
                <th>
                    CZW
                </th>
                <th>
                    PI
                </th>
                <th>
                    SO
                </th>
                <th>
                    NI
                </th>
            </tr>
        <?php
            if ($miesiac !== null && $rok !== null) {
                $pierwszyDzienTygodnia = (int) date("N", mktime(0, 0, 0, $miesiac, 1, $rok)); // 1 = PN ... 7 = NI
                $liczbaDni = (int) date("t", mktime(0, 0, 0, $miesiac, 1, $rok));
                $przesuniecie = $pierwszyDzienTygodnia - 1;
                $liczbaWierszy = (int) ceil(($przesuniecie + $liczbaDni) / 7);

                $komorka = 0;
                for ($wiersz = 0; $wiersz < $liczbaWierszy; $wiersz++) {
                    echo '<tr>';
                    for ($kolumna = 0; $kolumna < 7; $kolumna++) {
                        $dzien = $komorka - $przesuniecie + 1;
                        if ($dzien >= 1 && $dzien <= $liczbaDni) {
                            // data w formacie RRRR-MM-DD, takim jak w bazie
                            $data = sprintf('%04d-%02d-%02d', $rok, $miesiac, $dzien);

                            // sobota i niedziela na czerwono
                            if ($kolumna == 6 or $kolumna == 5){
                                $kolor = 'red';
                            } else {
                                $kolor = 'black';
                            }

                            // dzień z notatką dostaje dodatkową klasę

                          echo "<td class='" .  ($data === date('Y-m-d') ? ' today' : '') . "'><button type='submit' name='date' value='$data' class='"
                            . (isset($daysWithNote[$data] ) ? 'has-note' : '')
                            . "' style='color:$kolor;'>$dzien</button></td>";
                        } else {
                            echo '<td></td>'; // puste komorki przed 1. i po ostatnim dniu miesiaca
                        }
                        $komorka++;
                    }
                    echo '</tr>';
                }
            }
            ?>

        </table>
        <?php 
            echo(htmlspecialchars( $message));
             
      
        ?>
        <button formaction="logout.php">Wyloguj</button>
    </form>


    </table>
  </body>
</html>
