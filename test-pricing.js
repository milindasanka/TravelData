const axios = require('axios');
const fs = require('fs');

async function testPricing() {
    try {
        const flightDataStr = fs.readFileSync('storage/logs/flight_booking-2026-03-11.log', 'utf8');
        const match = flightDataStr.match(/\[2026-03-11 23:45:07\] local\.INFO: Flight search returned no flights \{(.*?)\}/s);
        // Let's actually find the first valid flight from the logs that was parsed today
       const parsedLogLines = flightDataStr.split('\n').filter(l => l.includes('Flight search completed successfully'));
       if (parsedLogLines.length === 0) {
           console.log("No successful flights in log.");
           return;
       }
       const lastSuccess = parsedLogLines[parsedLogLines.length - 1];
       const jsonMatch = lastSuccess.match(/\{.*\}/);
       const data = JSON.parse(jsonMatch[0]);
       const flight = data.response.flights[0];
       
       console.log("Testing with flight ref:", flight.refNumber);
       
       const res = await axios.post('http://127.0.0.1:8000/api/flights/fetch-pricing', { flight });
       console.log("RESPONSE:", JSON.stringify(res.data, null, 2));
    } catch (e) {
        console.error("ERROR:", e.response ? e.response.data : e.message);
    }
}
testPricing();
