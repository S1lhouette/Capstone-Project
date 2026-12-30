// server.js (root folder)
const express = require('express');
const bodyParser = require('body-parser');
const { GoogleGenerativeAI } = require("@google/generative-ai");

const app = express();
const PORT = 3000;
const API_KEY = "AIzaSyCNca7IH2M0SIuXzjopvMFg3DqdZn2nOUE"; // Your actual API key
const genAI = new GoogleGenerativeAI(API_KEY);

app.use(bodyParser.json());

app.post("/generate", async (req, res) => {
    const { city, days, pax, adults, children, elderly } = req.body;

    if (!city || !days || !pax || adults === undefined || children === undefined || elderly === undefined) {
        return res.status(400).json({ error: "City, days, pax, adults, children, and elderly counts are required." });
    }

    try {
        const model = genAI.getGenerativeModel({ model: "gemini-2.0-flash" });

        const prompt = `
Generate a detailed ${days}-day travel itinerary for a group visiting ${city}, Malaysia.
The group consists of ${adults} adults, ${children} children, and ${elderly} elderly individuals, making a total of ${pax} people.

**IMPORTANT GEOGRAPHIC PRECISION REQUIREMENTS:**
For EVERY SINGLE 'location' in the itinerary, you MUST include its precise 'latitude' and 'longitude' coordinates.
* Prioritize exact coordinates for well-known landmarks, attractions, and major establishments.
* If an exact coordinate for a very specific place (e.g., a small restaurant, a specific shop) is not commonly available or might be ambiguous, then provide the precise coordinates for the **nearest significant landmark, intersection, or the center of the immediate area (e.g., a specific street, plaza, or park)** where the activity would take place.
* DO NOT provide generic city center coordinates for specific locations if more precise ones are available.
* The 'latitude' and 'longitude' values MUST be numerical (e.g., 5.4244, 100.2689).

The itinerary should include:
- Daily activities
- Must-visit attractions
- Local food recommendations
- Cultural experiences

Tailor the suggestions to suit a group of ${pax}, considering convenience, group-friendly dining, transportation, and fun group experiences.

Respond in **this exact JSON format**:

{
  "title": "3-Day Trip to Penang",
  "itinerary": {
    "Day 1": [
      {
        "time": "09:00",
        "location": "Penang Hill Funicular Station (Lower Station)",
        "latitude": 5.4093, // EXAMPLE: MUST BE A NUMBER, More specific than just "Penang Hill"
        "longitude": 100.2796, // EXAMPLE: MUST BE A NUMBER
        "activity": "Take the funicular train and enjoy the panoramic view",
        "description": "Start the day with a trip up Penang Hill for a bird’s eye view of George Town. The funicular is the primary way up."
      },
      {
        "time": "13:00",
        "location": "Gurney Drive Hawker Centre",
        "latitude": 5.4385, // EXAMPLE: MUST BE A NUMBER
        "longitude": 100.3094, // EXAMPLE: MUST BE A NUMBER (If this is the exact hawker centre coordinate)
        "activity": "Lunch at a famous hawker centre",
        "description": "Indulge in authentic Penang hawker food like Char Kway Teow or Assam Laksa."
      }
    ],
    "Day 2": [
      {
        "time": "10:00",
        "location": "Chew Jetty (Clan Jetties)",
        "latitude": 5.4137, // EXAMPLE: MUST BE A NUMBER
        "longitude": 100.3392, // EXAMPLE: MUST BE A NUMBER
        "activity": "Explore the historical overwater villages",
        "description": "Walk along the wooden walkways and observe the unique overwater homes. Chew Jetty is one of the most famous."
      }
    ]
  }
}
Ensure ALL 'location' entries have corresponding 'latitude' and 'longitude' fields.
The 'latitude' and 'longitude' values MUST be numeric.
Keep the response valid JSON. Do not include markdown or comments.
`;
        
        const result = await model.generateContent(prompt);
        const response = await result.response;
        const text = response.text();

        // Extract JSON content from the raw response
        const jsonStart = text.indexOf("{");
        const jsonEnd = text.lastIndexOf("}") + 1;
        let rawJson = text.substring(jsonStart, jsonEnd);

        let itineraryData;
        try {
            itineraryData = JSON.parse(rawJson);
        } catch (e) {
            console.error("Initial JSON parsing failed:", e);
            console.error("Attempting to fix common LLM JSON issues...");

            // Attempt to fix common LLM JSON issues:
            // 1. Replace single quotes with double quotes for keys: 'key': -> "key":
            rawJson = rawJson.replace(/'([^']+?)':/g, '"$1":');
            // 2. Replace single quotes with double quotes for string values: : 'value' -> : "value"
            rawJson = rawJson.replace(/:\s*'([^']+?)'/g, ': "$1"');
            // 3. Attempt to quote unquoted keys if they are simple words (this is more risky)
            //    This regex tries to find word characters followed by a colon and not preceded by a quote.
            //    It can be imperfect, but helps with cases like {key: "value"}
            rawJson = rawJson.replace(/([{,]\s*)([a-zA-Z_]\w*)\s*:/g, '$1"$2":');

            try {
                itineraryData = JSON.parse(rawJson);
            } catch (retryError) {
                console.error("Retrying JSON parsing also failed:", retryError);
                console.error("Malformed JSON after attempted fixes:", rawJson); // Log the final malformed JSON
                return res.status(500).json({ error: "Error parsing AI response: Malformed JSON. Please try again or adjust prompt specificity." });
            }
        }

        res.json(itineraryData);

    } catch (error) {
        console.error("Error generating itinerary:", error);
        // Log the full raw response from Gemini if it's available (useful if substring logic is off)
        if (error.response && error.response.text) {
            console.error("Raw Gemini response (from API, not after substring):", await error.response.text());
        }
        res.status(500).json({ error: "Error generating itinerary. Please try again later." });
    }
});

app.listen(PORT, () => {
    console.log(`Node.js server running at http://localhost:${PORT}`);
});