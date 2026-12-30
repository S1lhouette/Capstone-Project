const fetch = require('node-fetch');

const generateItinerary = async (city, days, pax) => {
  const apiKey = 'AIzaSyCJkYbPnIKoZwmL_lD4lG5KwBnqI7QF44A'; 
  const url = `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=${apiKey}`;
  const prompt = `Generate a detailed ${days}-day travel itinerary for ${pax} people visiting ${city}, Malaysia. 
Include daily activities, must-visit attractions, local food recommendations, and cultural experiences. 
Tailor the suggestions to suit a group of ${pax}, considering convenience, group-friendly dining, transportation, and fun group experiences.`;

  const response = await fetch(url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({
      model: 'gemini-2.0-flash',
      input: prompt,
    }),
  });

  const data = await response.json();
  return data.itinerary || 'Unable to generate itinerary.';
};