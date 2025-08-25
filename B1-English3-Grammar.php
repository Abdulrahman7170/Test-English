<!-- klaar met deze pagin  -->
<?php
session_start();
$title = "B1 Grammar Test";

include "inc/function.php";
HTMLhead($title);
displaynav();
?>

<body>
    <div class="container-training">
        <h1>B1 Grammar practice 1</h1>
        <p>Choose the present simple or present continuous to complete the sentences below.</p>
        <form id="quizForm">
            <div class="question">
                <p>Rainforests 1. ...(disappear), and we all 2. ...(know) that humans are<br>
                the main cause of this destruction. Every year we 3. ...(cut down) an area of <br>
                rainforest the size of New Jersey.  Every hour we 4. ...(destroy) 6000 acres of<br>
                rainforest (that’s 4000 football fields). What we 5. ...(not realise) is that we<br>
                6. ...(destroy) the planet where our children and grandchildren have to live. We 7. ...(need)<br>
                the rainforests; they 8. ...(produce) oxygen and 9. ...(eliminate) carbon dioxide (C02), cleaning the atmosphere.<br>
                But why 10. ...(the forests/disappear) so quickly? Well, experts 11. ...(agree)  that there are two main reasons. The most important is human activity.<br>
                Big companies 12. ...(cut down) more and more trees every day and this 13. ...(cause)<br>
                damage to the land. The way of life in the rainforests 14. ...(also/change)<br>
                because of climate change. Now there is less rain and this 15. ...(cause)<br>
                more and more trees to die. As a consequence of the droughts, the risk of fires 16. ...(increase) dramatically.<br>
                Fortunately, it 17. ...(seem) that now some governments 18. ...(begin) to understand the problem, and they 19. ...(try)<br>
                to control these activities. Some of them really 20. ...(want)  to put an end to this problem,<br>
                although a few big companies with a lot of power are in their way.</p>

                <p>1. ...(disappear)</p>
                <label><input type="text" id="antwoord1" name="antwoord1"></label>
                <p>2. ...(know)</p>
                <label><input type="text" id="antwoord2" name="antwoord2"></label>
                <p>3. ...(cut down)</p>
                <label><input type="text" id="antwoord3" name="antwoord3"></label>
                <p>4. ...(destroy)</p>
                <label><input type="text" id="antwoord4" name="antwoord4"></label>
                <p>5. ...(not realise)</p>
                <label><input type="text" id="antwoord5" name="antwoord5"></label>
                <p>6. ...(destroy)</p>
                <label><input type="text" id="antwoord6" name="antwoord6"></label>
                <p>7. ...(need)</p>
                <label><input type="text" id="antwoord7" name="antwoord7"></label>
                <p>8. ...(produce)</p>
                <label><input type="text" id="antwoord8" name="antwoord8"></label>
                <p>9. ...(eliminate)</p>
                <label><input type="text" id="antwoord9" name="antwoord9"></label>
                <p>10. ...(the forests/disappear)</p>
                <label><input type="text" id="antwoord10" name="antwoord10"></label>
                <p>11. ...(agree)</p>
                <label><input type="text" id="antwoord11" name="antwoord11"></label>
                <p>12. ...(cut down)</p>
                <label><input type="text" id="antwoord12" name="antwoord12"></label>
                <p>13. ...(cause)</p>
                <label><input type="text" id="antwoord13" name="antwoord13"></label>
                <p>14. ...(also/change)</p>
                <label><input type="text" id="antwoord14" name="antwoord14"></label>
                <p>15. ...(cause)</p>
                <label><input type="text" id="antwoord15" name="antwoord15"></label>
                <p>16. ...(increase)</p>
                <label><input type="text" id="antwoord16" name="antwoord16"></label>
                <p>17. ...(seem)</p>
                <label><input type="text" id="antwoord17" name="antwoord17"></label>
                <p>18. ...(begin)</p>
                <label><input type="text" id="antwoord18" name="antwoord18"></label>
                <p>19. ...(try)</p>
                <label><input type="text" id="antwoord19" name="antwoord19"></label>
                <p>20. ...(want)</p>
                <label><input type="text" id="antwoord20" name="antwoord20"></label>
            </div>
        </form>
<div class="button-container">
        <a href="B1-English1-Grammar.php"><button class="button2" type="button">1</button></a>
        <a href="B1-English2-Grammar.php"><button class="button2" type="button">2</button></a>
    </div>

    <script>
    // Juiste antwoorden
    const answers = {
        antwoord1: "are disappearing",
        antwoord2: "know",
        antwoord3: "cut down",
        antwoord4: "destroy",
        antwoord5: "do not realise",
        antwoord6: "are destroying",
        antwoord7: "need",
        antwoord8: "produce",
        antwoord9: "eliminate",
        antwoord10: "are disappearing",
        antwoord11: "agree",
        antwoord12: "cut down",
        antwoord13: "causes",
        antwoord14: "is also changing",
        antwoord15: "causes",
        antwoord16: "is increasing",
        antwoord17: "seems",
        antwoord18: "are beginning",
        antwoord19: "are trying",
        antwoord20: "want"
    };

    const form = document.getElementById("quizForm");

    // Maak een knop om te controleren
    const checkBtn = document.createElement("button");
    checkBtn.type = "button";
    checkBtn.textContent = "Check answers";
    form.appendChild(checkBtn);

    checkBtn.addEventListener("click", () => {
        let correctCount = 0;

        for (let i = 1; i <= 20; i++) {
            const input = document.getElementById("antwoord" + i);
            const userAnswer = input.value.trim().toLowerCase();
            const correctAnswer = answers["antwoord" + i].toLowerCase();

            if (userAnswer === correctAnswer) {
                input.style.borderColor = "green";
                correctCount++;
            } else {
                input.style.borderColor = "red";
            }
        }

        alert(`You got ${correctCount} out of 20 correct.`);
    });
    fetch("score_opslaan.php", {
  method: "POST",
  headers: {
    "Content-Type": "application/json"
  },
  body: JSON.stringify({
    name: "B1 Grammar Test",
    subject: "English Grammar",
    score: score,
    date: new Date().toISOString().split('T')[0]
  })
})
.then(response => response.text())
.then(data => console.log("Score opgeslagen:", data))
.catch(error => console.error("Fout bij verzenden:", error));

</script>
<?php HTMLfooter(); ?>
</body>