const fleet = [
    {code: "r-01", type: "road", rate: 18, size: "M" ,out: true },
    {code: "r-02", type: "elecric", rate: 28, size: "M" ,out: true },
    {code: "r-03", type: "road", rate: 38, size: "M" ,out: true },
    {code: "r-04", type: "elecric", rate: 25, size: "M" ,out: true },
    {code: "r-05", type: "road", rate: 21, size: "M" ,out: true },
    {code: "r-06", type: "unicycle", rate: 11, size: "M" ,out: true },
    {code: "r-07", type: "elecric", rate: 24, size: "M" ,out: true },
    {code: "r-08", type: "road", rate: 54, size: "M" ,out: true },
];

function fleetValue(fleet){
    for (const vehicle of fleet){
        console.log(vehicle.rate);
    }
}