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
        <h1>A1 Grammar practice 3</h1>
        <p>Present simple forms of ‘to be’: am/is/are</p>

        <form id="quizForm" onsubmit="event.preventDefault(); checkAnswers();">
            <div class="question">
                <p>1. She is a teacher. ⇒ ... a teacher. ⇒ ... a teacher?</p>
                <label><input type="text" id="antwoord1" name="antwoord1"></label>
                <label><input type="text" id="antwoord2" name="antwoord2"></label>

                <p>2. They're in Berlin. ⇒ ... in Berlin. ⇒ ... in Berlin?</p>
                <label><input type="text" id="antwoord3" name="antwoord3"></label>
                <label><input type="text" id="antwoord4" name="antwoord4"></label>

                <p>3. It's a nice day. ⇒ ... a nice day. ⇒ ... a nice day?</p>
                <label><input type="text" id="antwoord5" name="antwoord5"></label>
                <label><input type="text" id="antwoord6" name="antwoord6"></label>

                <p>4. I am very excited. ⇒ ... very excited. ⇒ ... very excited?</p>
                <label><input type="text" id="antwoord7" name="antwoord7"></label>
                <label><input type="text" id="antwoord8" name="antwoord8"></label>

                <p>5. We are students. ⇒ ... students. ⇒ ... students?</p>
                <label><input type="text" id="antwoord9" name="antwoord9"></label>
                <label><input type="text" id="antwoord10" name="antwoord10"></label>

                <p>6. You are right. ⇒ ... right. ⇒ ... right?</p>
                <label><input type="text" id="antwoord11" name="antwoord11"></label>
                <label><input type="text" id="antwoord12" name="antwoord12"></label>

                <p>7. It's 6 o'clock. ⇒ ... 6 o'clock. ⇒ ... 6 o'clock?</p>
                <label><input type="text" id="antwoord13" name="antwoord13"></label>
                <label><input type="text" id="antwoord14" name="antwoord14"></label>

                <p>8. The table is blue. ⇒ ... blue. ⇒ ... blue?</p>
                <label><input type="text" id="antwoord15" name="antwoord15"></label>
                <label><input type="text" id="antwoord16" name="antwoord16"></label>

                <p>9. He is the new manager. ⇒ ... the new manager. ⇒ ... the new manager?</p>
                <label><input type="text" id="antwoord17" name="antwoord17"></label>
                <label><input type="text" id="antwoord18" name="antwoord18"></label>

                <p>10. They are sorry. ⇒ ... sorry. ⇒ ... sorry?</p>
                <label><input type="text" id="antwoord19" name="antwoord19"></label>
                <label><input type="text" id="antwoord20" name="antwoord20"></label>
            </div>

            <button type="submit" class="button">Check Answers</button>
        </form>
<div class="button-container">
        <a href="A1-English1-Grammar.php"><button class="button2">1</button></a>
        <a href="A1-English2-Grammar.php"><button class="button2">2</button></a>
        <a href="A1-English4-Grammar.php"><button class="button2">4</button></a>
</div>
        <div id="result"></div>
    </div>

<script>
function checkAnswers() {
    const correctAnswers = {
        antwoord1: ["she isn't", "she is not", "she's not"],
        antwoord2: ["is she"],
        antwoord3: ["they aren't", "they are not", "they're not"],
        antwoord4: ["are they"],
        antwoord5: ["it isn't", "it is not", "it's not"],
        antwoord6: ["is it"],
        antwoord7: ["i'm not"],
        antwoord8: ["am i"],
        antwoord9: ["we aren't", "we are not", "we're not"],
        antwoord10: ["are we"],
        antwoord11: ["you aren't", "you are not", "you're not"],
        antwoord12: ["are you"],
        antwoord13: ["it isn't", "it is not", "it's not"],
        antwoord14: ["is it"],
        antwoord15: ["the table isn't", "the table is not", "the table's not"],
        antwoord16: ["is the table"],
        antwoord17: ["he isn't", "he is not", "he's not"],
        antwoord18: ["is he"],
        antwoord19: ["they aren't", "they are not", "they're not"],
        antwoord20: ["are they"]
    };

    let score = 0;
    let total = Object.keys(correctAnswers).length;
    let resultHTML = "<h2>Your Results:</h2><ul>";

    for (let i = 1; i <= total; i++) {
        let key = "antwoord" + i;
        let userAnswer = document.getElementById(key).value.trim().toLowerCase();
        let acceptedAnswers = correctAnswers[key];

        // Check if userAnswer matches any accepted answer
        if (acceptedAnswers.includes(userAnswer)) {
            score++;
            resultHTML += `<li>Question ${i}: ✅ Correct</li>`;
        } else {
            resultHTML += `<li>Question ${i}: ❌ Incorrect (your answer: <strong>${userAnswer || "none"}</strong>, correct: <strong>${acceptedAnswers.join(" / ")}</strong>)</li>`;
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
<?php HTMLfooter(); ?>
</body>
