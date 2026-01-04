let display = document.getElementById("display");
let currentInput = "";

function appendNumber(number) {
    if (currentInput === "0") {
        currentInput = number;
    } else {
        currentInput += number;
    }
    display.value = currentInput;
}

function appendOperator(operator) {
    if (currentInput === "") return;

    //Mengambil last char dari calculator, tujuannya untuk mencegah dua operator berturut-turut.
    const lastChar = currentInput.slice(-1); 
    if ("+-*/".includes(lastChar)) {
        currentInput = currentInput.slice(0, -1) + operator; //operator tidak double
    } else {
        currentInput += operator;
    }
    display.value = currentInput;
}

function clearDisplay() {
    currentInput = "";
    display.value = "0";
}

function calculate() {
    try {
        //eval() -> Menghitung semua proses dalam matematik
        //tipe data asal valid logic mtk string juga bisa, dan returnnya ada int
        currentInput = eval(currentInput).toString();
        display.value = currentInput;
    } catch (error) {
        display.value = "Error";
        currentInput = "";
    }
}