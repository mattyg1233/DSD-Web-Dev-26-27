function dailyRate(type){
    if (type === 'road'){
        return 28;
    } else if (type === 'hybrid') {
        return 22;
    } else if (type === 'electric') {
        return 40;
    } else {
        return 18;
    }
}

function hiretotal(typecost, days) {
     let total = typecost * days; 
     return total;
}



let type = "road";
let days = 5;


const typecost = dailyRate(type); 
console.log(`Daily Cost: ${typecost}`); 


console.log(`Total Hire Cost: ${hiretotal(typecost, days)}`);