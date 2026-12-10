const bikes =  ["hybrid","electric","submersible"];

for (bike of bikes){
    console.log(bike);
}

const days = [1,2,5,7];
let total = 0;
for (day of days){
    total = total + day;
}
console.log(total)

function band(d) {
    if (d >= 7) {
        return "week plus";
    } else if (d >= 3) {
        return "short break";
    } 
    return "day hire"; 
}

console.log(band(4));