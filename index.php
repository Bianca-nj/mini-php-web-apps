<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
    <link rel="stylesheet" href="style.css">
    <style>
       body {
  font-family: Arial, sans-serif;
  background: linear-gradient(135deg, #fdf0d5, #f8e1b6);
  margin: 0;
  padding: 0;
  text-align: center;
}

/* Navigation bar */
.navbar {
  background: #333;
  padding: 10px 20px;
  display: flex;
  justify-content: flex-end;
  gap: 10px;
}

.nav-btn {
  background: #ff9800;
  color: white;
  border: none;
  padding: 8px 16px;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
  text-decoration: none;
}

.nav-btn:hover {
  background: #e68900;
}

.title {
  margin: 20px;
  font-size: 2rem;
  color: #333;
}

/* Calculator */
.calculator-card {
  width: 300px;
  margin: 20px auto;
  padding: 20px;
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.display {
  width: 90%;
  height: 50px;
  font-size: 22px;
  margin-bottom: 15px;
  text-align: right;
  padding: 5px 10px;
  border: 2px solid #ddd;
  border-radius: 8px;
  background: #f9f9f9;
}

/* Buttons grid */
.buttons {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 5px;
}

.buttons button {
  padding: 15px;
  font-size: 16px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  background: #ffebcd;
  transition: background 0.2s;
  color: black;
}

.buttons button:hover {
  background: #ffd699;
}

/* History Sidebar */
.history-sidebar {
  position: fixed;
  top: 0;
  right: -350px; /* hidden off-screen */
  width: 300px;
  height: 100%;
  background: #fff;
  box-shadow: -3px 0 8px rgba(0,0,0,0.3);
  padding: 20px;
  overflow-y: auto;
  transition: right 0.3s ease-in-out;
  z-index: 1000;
}

.history-sidebar.open {
  right: 0; /* slide in */
}

.history-sidebar h2 {
  margin-top: 0;
  font-size: 1.3rem;
  border-bottom: 1px solid #ddd;
  padding-bottom: 5px;
}

.history-sidebar ul {
  list-style: none;
  padding: 0;
  margin: 10px 0;
}

.history-sidebar li {
  padding: 8px;
  border-bottom: 1px solid #eee;
  font-size: 14px;
}

.close-btn {
  background: none;
  border: none;
  font-size: 18px;
  cursor: pointer;
  float: right;
  color: #666;
}

.close-btn:hover {
  color: red;
}


    </style>
</head>
<body>
 <nav class="navbar">
    <a href="home.html" class="nav-btn">🏠 Home</a>
    <button class="nav-btn" onclick="toggleHistory()">📜 History</button>
  </nav>

  <h1 class="title">CALCULATOR</h1>

  <!-- Calculator -->
  <div class="calculator-card">
       
       <input type="text" class="display" id="display" readonly>
       <div class="buttons">
        <button onclick="append ('1')">1</button>
        <button onclick="append ('2')">2</button>
        <button onclick="append ('3')">3</button>
        <button onclick="append ('/')">/</button>
        <button onclick="append ('4')">4</button>
        <button onclick="append ('5')">5</button>
        <button onclick="append ('6')">6</button>
        <button onclick="append ('*')">*</button>
        <button onclick="append ('7')">7</button>
        <button onclick="append ('8')">8</button>
        <button onclick="append ('9')">9</button>
        <button onclick="append ('-')">-</button>
        <button onclick="append ('C')">C</button>
        <button onclick="append ('0')">0</button>
       <button onclick="append('DEL')">DEL</button>
        <button onclick="append ('+')">+</button>
        <button onclick="append('.')">.</button>
        <button onclick="append('(')">(</button>
        <button onclick="append(')')">)</button>
       <button onclick="append ('=')">=</button>
       <button onclick="append('ANS')">ANS</button>
       </div>
    </div>

    <!-- History Panel -->
  <div id="historySection" class="history-sidebar">
    <button class="close-btn" onclick="toggleHistory()">✖</button>
    <h2>Calculation History</h2>
    <ul id="history"></ul>
  </div> 
    
    <script>
    let display = document.getElementById('display');
     let lastAnswer = ""; // store the last result

function append(value) {
    if (value === 'C') {
        display.value = ''; // Clear the display
    } else if (value === 'DEL') {
        display.value = display.value.slice(0, -1); // Remove last character
    }else if (value === '=') {
    try {
        let result = eval(display.value);
        let expression = display.value;

        display.value = result; 
        lastAnswer = result; // store result for ANS

        // Send to backend
fetch("api.php?type=calc", 
 {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "expression=" + encodeURIComponent(expression) + "&result=" + encodeURIComponent(result)
})
.then(response => response.json())
.then(data => {
    console.log(data); // just to debug
    loadHistory(); // refresh history after saving
});
} catch (e) {
            display.value = 'Error';
        }
   } else if (value === 'ANS') {
            // ✅ recall the last answer
            if (lastAnswer !== "") {
                display.value += lastAnswer;
            }
        } else {
            display.value += value;
        }
    }
    

function loadHistory() {
  fetch("api.php?type=calc")
        .then(response => response.json())
        .then(data => {
            let list = document.getElementById("history");
            list.innerHTML = "";
            data.forEach(item => {
                let li = document.createElement("li");
                li.textContent = item.expression + " = " + item.result;
                list.appendChild(li);
            });
        });
}


function toggleHistory() {
  let section = document.getElementById("historySection");
  if (section.classList.contains("open")) {
    section.classList.remove("open");
  } else {
    section.classList.add("open");
    loadHistory(); // reload history when opened
  }
}

</script>

</body>
</html>