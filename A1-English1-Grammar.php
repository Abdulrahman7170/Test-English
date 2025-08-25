<!-- klaar met deze pagin  -->
<?php
session_start();
$title = "A1 Grammar Test";

include "inc/function.php"; 
HTMLhead($title);           
displaynav();
?>

<body>
    <div class="container-training">
        <h1>A1 Grammar practice 1</h1>
        <p>Present simple forms of ‘to be’: am/is/are</p>

       <form id="quizForm" onsubmit="event.preventDefault(); checkAnswers();">
    <div class="question">
        <p>1. A: ... you a teacher? B: Yes, I ... </p>
        <p>A:</p>
        <label><input type="radio" name="q1a" value="Are"> Are</label>
        <label><input type="radio" name="q1a" value="Is"> Is</label>
        <p>B:</p>
        <label><input type="radio" name="q1b" value="are"> are</label>
        <label><input type="radio" name="q1b" value="am"> am</label>
    </div>

    <div class="question">
        <p>2. A: ... your name Marcus? B: Yes, it ...</p>
        <p>A:</p>
        <label><input type="radio" name="q2a" value="Are"> Are</label>
        <label><input type="radio" name="q2a" value="Is"> Is</label>
        <p>B:</p>
        <label><input type="radio" name="q2b" value="are"> are</label>
        <label><input type="radio" name="q2b" value="is"> is</label>
    </div>

    <div class="question">
        <p>3. A: ... your children here? B: No, they ...</p>
        <p>A:</p>
        <label><input type="radio" name="q3a" value="Are"> Are</label>
        <label><input type="radio" name="q3a" value="am"> am</label>
        <p>B:</p>
        <label><input type="radio" name="q3b" value="aren't"> aren't</label>
        <label><input type="radio" name="q3b" value="isn't"> isn't</label>
    </div>

    <div class="question">
        <p>4. A: ... this your suitcase? B: No, it ...</p>
        <p>A:</p>
        <label><input type="radio" name="q4a" value="Are"> Are</label>
        <label><input type="radio" name="q4a" value="Is"> Is</label>
        <p>B:</p>
        <label><input type="radio" name="q4b" value="isn't"> isn't</label>
        <label><input type="radio" name="q4b" value="aren't"> aren't</label>
    </div>

    <div class="question">
        <p>5. A: Where ... we? B: I think this ... Oxford street.</p>
        <p>A:</p>
        <label><input type="radio" name="q5a" value="are"> are</label>
        <label><input type="radio" name="q5a" value="am"> am</label>
        <label><input type="radio" name="q5a" value="is"> is</label>
        <p>B:</p>
        <label><input type="radio" name="q5b" value="are"> are</label>
        <label><input type="radio" name="q5b" value="is"> is</label>
    </div>

    <div class="question">
        <p>6. A:... it Saturday today? B: No, It ... Sunday.</p>
        <p>A:</p>
        <label><input type="radio" name="q6a" value="Is"> Is</label>
        <label><input type="radio" name="q6a" value="Are"> Are</label>
        <p>B:</p>
        <label><input type="radio" name="q6b" value="'s"> 's</label>
        <label><input type="radio" name="q6b" value="'re"> 're</label>
    </div>

    <div class="question">
        <p>7. A: ... your friends from the UK? B: No, ... from the US.</p>
        <p>A:</p>
        <label><input type="radio" name="q7a" value="Is"> Is</label>
        <label><input type="radio" name="q7a" value="Are"> Are</label>
        <p>B:</p>
        <label><input type="radio" name="q7b" value="they are"> they are</label>
        <label><input type="radio" name="q7b" value="he is"> he is</label>
    </div>

    <div class="question">
        <p>8. A: Hello, Maria. How ... you? B: ... fine, thanks.</p>
        <p>A:</p>
        <label><input type="radio" name="q8a" value="are"> are</label>
        <label><input type="radio" name="q8a" value="am"> am</label>
        <p>B:</p>
        <label><input type="radio" name="q8b" value="I are"> I are</label>
        <label><input type="radio" name="q8b" value="I'm"> I'm</label>
    </div>

    <div class="question">
        <p>9. A: How old ... Peter? B: I think ... 30 years old.</p>
        <p>A:</p>
        <label><input type="radio" name="q9a" value="are"> are</label>
        <label><input type="radio" name="q9a" value="is"> is</label>
        <p>B:</p>
        <label><input type="radio" name="q9b" value="it is"> it is</label>
        <label><input type="radio" name="q9b" value="he is"> he is</label>
    </div>

    <div class="question">
        <p>10. A: ... David and Molly here? B: Yes,... next to the door.</p>
        <p>A:</p>
        <label><input type="radio" name="q10a" value="Is"> Is</label>
        <label><input type="radio" name="q10a" value="Are"> Are</label>
        <p>B:</p>
        <label><input type="radio" name="q10b" value="we're"> we're</label>
        <label><input type="radio" name="q10b" value="they're"> they're</label>
    </div>



            <button type="submit" class="button">Check Answers</button>
        </form>
<div class="button-container">
        <a href="A1-English2-Grammar.php"><button class="button2">2</button></a>
        <a href="A1-English3-Grammar.php"><button class="button2">3</button></a>
        <a href="A1-English4-Grammar.php"><button class="button2">4</button></a>
</div>
        <div id="result"></div>

 
  <script>
function checkAnswers() {
  const correctAnswers = {
    q1a: "Are", q1b: "am",
    q2a: "Is",  q2b: "is",
    q3a: "Are", q3b: "aren't",
    q4a: "Is",  q4b: "isn't",
    q5a: "are", q5b: "is",
    q6a: "Is",  q6b: "'s",
    q7a: "Are", q7b: "they are",
    q8a: "are", q8b: "I'm",
    q9a: "is",  q9b: "he is",
    q10a:"Are", q10b:"they're"
  };

  let score = 0;
  let total = Object.keys(correctAnswers).length;
  let resultHTML = "<h2>Your Results:</h2><ul>";

  for (let key in correctAnswers) {
    const selected = document.querySelector(`input[name="${key}"]:checked`);
    const userAnswer = selected ? selected.value : "";
    const correctAnswer = correctAnswers[key];

    if (userAnswer === correctAnswer) {
      score++;
      resultHTML += `<li>${key}: ✅ Correct</li>`;
    } else {
      resultHTML += `<li>${key}: ❌ Incorrect (your answer: <strong>${userAnswer || "none"}</strong>, correct: <strong>${correctAnswer}</strong>)</li>`;
    }
  }

  resultHTML += `</ul><p><strong>Score: ${score} / ${total}</strong></p>`;
  document.getElementById("result").innerHTML = resultHTML;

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
}
</script>

    </div>
    <?php HTMLfooter(); ?>
</body>
