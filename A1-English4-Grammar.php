
<?php
session_start();
$title = "A1 Grammar Test";

include "inc/function.php";
HTMLhead($title);
displaynav();
?>

<body>
    <div class="container-training">
        <h1>A1 Grammar practice 4</h1>
        <p>Present simple forms of ‘to be’: am/is/are</p>

        <form id="quizForm">
            <div class="question">
                <p>1. SOFIE: Hello. ...(1) you from here?</p>
                <label><input type="text" id="antwoord1" name="antwoord1"></label>

                <p>2. DINO: No, we ...(2) . And you? ...(3)  you from here?</p>
                <label><input type="text" id="antwoord2" name="antwoord2"></label>
                <label><input type="text" id="antwoord3" name="antwoord3"></label>

                <p>3. SOFIE: No, I ...(4) from France. My name ...(5) SOFIE.</p>
                <label><input type="text" id="antwoord4" name="antwoord4"></label>
                <label><input type="text" id="antwoord5" name="antwoord5"></label>

                <p>4. DINO: Nice to meet you. I ...(6) DINO. And this ...(7) Francesca.</p>
                <label><input type="text" id="antwoord6" name="antwoord6"></label>
                <label><input type="text" id="antwoord7" name="antwoord7"></label>

                <p>5. SOFIE: Where ...(8) you from?</p>
                <label><input type="text" id="antwoord8" name="antwoord8"></label>

                <p>6. DINO: We ...(9) from Italy.</p>
                <label><input type="text" id="antwoord9" name="antwoord9"></label>

                <p>7. SOFIE: ...(10) you from Rome?</p>
                <label><input type="text" id="antwoord10" name="antwoord10"></label>

                <p>8. DINO: No, we ...(11) . We ...(12)  from the north of Italy. I ...(13)  from Torino, and Francesca ...(14)  from Milano.</p>
                <label><input type="text" id="antwoord11" name="antwoord11"></label>
                <label><input type="text" id="antwoord12" name="antwoord12"></label>
                <label><input type="text" id="antwoord13" name="antwoord13"></label>
                <label><input type="text" id="antwoord14" name="antwoord14"></label>

                <p>9. SOFIE: ...(15) you here on holiday?</p>
                <label><input type="text" id="antwoord15" name="antwoord15"></label>

                <p>10. DINO: No, we ...(16) . It ...(17)  a study trip. This ...(18) a beautiful place.</p>
                <label><input type="text" id="antwoord16" name="antwoord16"></label>
                <label><input type="text" id="antwoord17" name="antwoord17"></label>
                <label><input type="text" id="antwoord18" name="antwoord18"></label>

                <p>11. SOFIE: Yes, it ...(19) . ...(20)  the trip nice?</p>
                <label><input type="text" id="antwoord19" name="antwoord19"></label>
                <label><input type="text" id="antwoord20" name="antwoord20"></label>

                <p>DINO: Very nice</p>
            </div>
        </form>
<div class="button-container">
        <a href="A1-English1-Grammar.php"><button class="button2">1</button></a>
        <a href="A1-English2-Grammar.php"><button class="button2">2</button></a>
        <a href="A1-English3-Grammar.php"><button class="button2">3</button></a>
</div>
        <div id="result"></div>

        <script>
const correctAnswers = {
  antwoord1: "Are",
  antwoord2: "are not",
  antwoord3: "Are",
  antwoord4: "am",
  antwoord5: "is",
  antwoord6: "am",
  antwoord7: "is",
  antwoord8: "are",
  antwoord9: "are",
  antwoord10: "Are",
  antwoord11: "are not",
  antwoord12: "are",
  antwoord13: "am",
  antwoord14: "is",
  antwoord15: "Are",
  antwoord16: "are not",
  antwoord17: "is",
  antwoord18: "is",
  antwoord19: "is",
  antwoord20: "Is"
};

function checkAnswers() {
  let totalCorrect = 0;
  let output = "<h2>Resultaten:</h2><ul>";

  for (const [key, correctAnswer] of Object.entries(correctAnswers)) {
    const userAnswer = document.getElementById(key).value.trim();
    if (userAnswer.toLowerCase() === correctAnswer.toLowerCase()) {
      output += `<li>${key}: Correct (${userAnswer})</li>`;
      totalCorrect++;
    } else {
      output += `<li>${key}: Fout. Jouw antwoord: "${userAnswer}". Correct: "${correctAnswer}"</li>`;
    }
  }
  output += `</ul><p>Je hebt ${totalCorrect} van de ${Object.keys(correctAnswers).length} goed.</p>`;
  document.getElementById("result").innerHTML = output;
}

document.getElementById("quizForm").addEventListener("submit", function(e) {
  e.preventDefault();  // Voorkomt herladen van de pagina
  checkAnswers();
});

fetch("score_opslaan.php", {
  method: "POST",
  headers: {
    "Content-Type": "application/json"
  },
  body: JSON.stringify({
    name: "A1 Grammar Test",
    subject: "English Grammar",
    score: score,
    date: new Date().toISOString().split('T')[0]
  })
})
.then(response => response.text())
.then(data => console.log("Score opgeslagen:", data))
.catch(error => console.error("Fout bij verzenden:", error));

</script>

<button type="submit" form="quizForm" class="button">Check antwoorden</button>
<?php HTMLfooter(); ?>
</body>