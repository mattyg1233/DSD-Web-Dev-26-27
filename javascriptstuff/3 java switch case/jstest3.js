let hour = 4;
let baseprice = 25
let multiplier = 1.0
let bikeType = "Sport"

// if (hour > 4){
//     price = 30;
//     console.log("Over is flat fee of £30");
// }else{
//     price = 10;
//     console.log("4 hour or less is £10 ");
// }
// console.log(`final hire price is £${price}`);

// if (hour <=2){
//     price = 10
// } else if (hour <=4){
//     price = 25
// } else {
//     price = 45
// }


switch (bikeType){
    case "Electric":
        multiplier = 2.5
        break;
    case "Sports":
        multiplier = 1.0
        break;
    case "flying":
        multiplier = 5
        break;
    default:
        break;
}

finalprice = baseprice * multiplier * hour
console.log("total price " + finalprice)