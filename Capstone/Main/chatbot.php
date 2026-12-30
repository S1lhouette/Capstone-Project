<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Go Lah!</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* Chatbot Icon */
        #chatbot-icon {
            position: fixed;
            bottom: 32px; 
            right: 32px;
            background-color: #4c51af;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 30px;
            user-select: none;
            z-index: 10010; 
            transition: width 0.2s, height 0.2s, font-size 0.2s, bottom 0.2s, right 0.2s;
        }

        /* Chatbot Popup */
        #chatbot-popup {
            position: fixed;
            bottom: 90px;
            right: 20px;
            width: 400px;
            height: 550px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.3);
            display: flex;
            flex-direction: column;
            font-family: "Inter", sans-serif;
            z-index: 9999;
            overflow: hidden;
            transform: translateY(100%) scale(0.8);
            opacity: 0;
            transition: transform 0.3s ease-out, opacity 0.3s ease-out;
            pointer-events: none;
            max-width: 95vw;
            max-height: 90vh;
        }

        #chatbot-popup.open {
            transform: translateY(0) scale(1);
            opacity: 1;
            pointer-events: auto;
        }

        /* Chatbot Header */
        #chatbot-header {
            background: #4c51af;
            color: white;
            padding: 12px 16px;
            border-radius: 10px 10px 0 0;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            cursor: pointer;
        }

        /* Chat Window */
        .chat-window {
            flex: 1;
            padding: 0px;
            overflow: hidden;
            background: #f8f9fa;
            display: flex;
            flex-direction: column;
        }

        #message-container {
            flex-grow: 1;
            padding: 16px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        /* Chat Bubbles */
        .chat-bubble {
            max-width: 85%;
            padding: 10px 14px;
            border-radius: 18px;
            font-size: 15px;
            line-height: 1.6;
            word-wrap: break-word;
        }

        .chat-bubble.user {
            align-self: flex-end;
            background-color: #4c51af;
            color: white;
        }

        .chat-bubble.bot {
            align-self: flex-start;
            background-color: #e9f0ff;
            color: #333;
        }

        /* Question Buttons */
        .questions-container {
            padding: 10px;
            background-color: white;
            border-top: 1px solid #ccc;
            display: flex;
            flex-direction: column;
            gap: 8px;
            box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.03);
            max-height: 180px;           /* Limit height */
            overflow-y: auto;            /* Make scrollable if too many questions */
            scrollbar-width: thin;       
        }

        .question-btn {
            width: 100%;
            padding: 10px;
            background-color: #f0f0f0;
            color: #333;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-align: left;
            font-size: 15px;
            transition: background-color 0.2s;
        }

        .question-btn:hover {
            background-color: #e0e0e0;
        }

        /* Back Button */
        #back-button-wrapper {
            padding: 10px;
            background-color: white;
            border-top: 1px solid #ccc;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.03);
        }

        .back-btn {
            width: 100%;
            padding: 10px;
            background-color: #607D8B;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-align: center;
            font-size: 15px;
            transition: background-color 0.2s;
        }

        .back-btn:hover {
            background-color: #546E7A;
        }

        .hidden {
            display: none !important;
        }

        
        @media (max-width: 880px) {
            #chatbot-icon {
                width: 48px !important;
                height: 48px !important;
                font-size: 22px !important;
                bottom: 80px !important; 
                right: 16px !important;
            }

            #chatbot-popup {
                width: 90vw !important;
                min-width: 0 !important;
                max-width: 95vw !important;
                height: 70vh !important;
                min-height: 320px !important;
                right: 2vw !important;
                bottom: 60px !important;
                border-radius: 10px !important;
                font-size: 15px !important;
            }
        }

        @media (max-width: 600px) {
            #chatbot-icon {
                width: 44px !important;
                height: 44px !important;
                font-size: 20px !important;
                bottom: 50px !important; 
                right: 10px !important;
            }
            #chatbot-popup {
                width: 94vw !important;
                min-width: 0 !important;
                max-width: 97vw !important;
                height: 65vh !important;
                min-height: 250px !important;
                right: 2vw !important;
                bottom: 60px !important;
                border-radius: 10px !important;
                font-size: 14px !important;
            }
            #chatbot-header {
                font-size: 14px !important;
                padding: 10px 8px !important;
            }
            .chat-window {
                padding: 0 !important;
            }
            #message-container {
                padding: 10px 4px !important;
                font-size: 14px !important;
            }
            .chat-bubble {
                font-size: 13px !important;
                padding: 8px 10px !important;
                max-width: 95vw !important;
            }
            .questions-container {
                padding: 6px !important;
                gap: 6px !important;
                max-height: 100px;
            }
            .question-btn, .back-btn {
                font-size: 13px !important;
                padding: 8px !important;
                border-radius: 5px !important;
            }
        }

        /* Optional: prettier scrollbar for Webkit browsers */
        .questions-container::-webkit-scrollbar {
            width: 6px;
        }
        .questions-container::-webkit-scrollbar-thumb {
            background: #e0e0e0;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <div id="chatbot-icon">
        💬
    </div>

    <div id="chatbot-popup">
        <div id="chatbot-header">
            Go Lah! Support
        </div>
        <div class="chat-window">
            <div id="message-container"></div>
            <div id="category-buttons-container" class="questions-container"></div>
            <div id="question-buttons-container" class="questions-container hidden"></div>
            <div id="back-button-wrapper" class="hidden">
                <button id="back-button" class="back-btn">← Back to Categories</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chatData = {
                "🧭 About Go Lah!": {
                    questions: {
                        "What is Go Lah! and how does it work?": "Go Lah! is a smart travel itinerary planning app focused on Malaysian destinations. It uses AI to generate personalized trip plans and allows manual customization to fit your needs.",
                        "Which countries is Go Lah! focused on?": "Go Lah! currently focuses on destinations within Malaysia only.",
                        "Who is Go Lah! designed for?": "It’s designed for solo travellers, families, and groups—both local and international visitors exploring Malaysia.",
                        "What makes Go Lah! different from other travel apps?": "Go Lah! doesn’t handle bookings—it specializes in AI-powered itinerary generation, highlighting hidden gems, and offering access to local guides.",
                        "Can Go Lah! help with last-minute trip planning?": "Yes! You can quickly generate a full itinerary based on your travel dates, location, and preferences."
                    }
                },
                "👤 Account & Access": {
                    questions: {
                        "Do I need an account to use Go Lah!?": "Yes, you need an account to save and manage itineraries. You can sign up using email or Google login.",
                        "What are the benefits of having an account?": "An account lets you save itineraries, access them across devices, customize plans, and connect with tour guides.",
                        "How do I reset my password?": "Click on “Forgot Password” at login. A reset link will be sent to your registered email.",
                        "Can I delete my Go Lah! account?": "Yes, you can delete your account directly from the profile page. All your data will be permanently removed."
                    }
                },
                "📅 Itinerary Planning": {
                    questions: {
                        "How does the AI itinerary planner work?": "Enter your destination, travel dates, group size/type, and preferences. Go Lah! generates a daily itinerary tailored to your needs.",
                        "Can I customize my itinerary?": "Absolutely! You can edit, reorder, add, or remove any entries in your itinerary.",
                        "Can I plan multi-day trips with Go Lah!?": "Yes, Go Lah! supports multi-day itineraries based on your selected duration.",
                        "Can I add my own activities or notes?": "Yes. You can manually add activities or notes to specific time slots.",
                        "Will the AI consider my travel pace?": "Yes. You can select a preferred pace (relaxed, moderate, packed), and the itinerary will adjust accordingly.",
                        "Can I regenerate my itinerary?": "Yes, you can regenerate the itinerary anytime with updated inputs or preferences."
                    }
                },
                "📍 Destinations & Recommendations": {
                    questions: {
                        "Does Go Lah! only recommend popular tourist spots?": "No. It includes hidden gems and lesser-known attractions for a more local experience.",
                        "Can I explore sample itineraries?": "Yes. Go Lah! provides ready-made sample itineraries for different travel styles.",
                        "How does Go Lah! choose what to recommend?": "Recommendations are based on popularity, user reviews, local insights, and your preferences.",
                        "Will I get food or restaurant suggestions?": "Yes. Food stops and local eateries are included based on your destination and interests."
                    }
                },
                "🧑‍✈️ Tour Guide Features": {
                    questions: {
                        "How can I connect with local tour guides?": "Guides are listed based on your destination. You can contact them via the email or phone number shown on their profile.",
                        "How do I register as a tour guide?": "Choose “Tour Guide” during sign-up and fill in the required details. You’ll receive an approval or rejection email after review.",
                        "How are tour guides verified?": "Go Lah! verifies guides manually based on their credentials, local knowledge, and submitted information.",
                        "Can I leave a review for a tour guide?": "Yes, you can leave both a rating and a written review for trips and tour guides after your experience.",
                        "Do tour guides pay to be listed?": "No. Listing as a tour guide is currently free."
                    }
                },
                "💸 Pricing & Platform": {
                    questions: {
                        "Is Go Lah! free to use?": "Yes! All features are currently free for all users.",
                        "Is Go Lah! available on Android and iOS?": "Yes. It runs on a responsive web interface, so it works on both platforms through your browser."
                    }
                },
                "👥 User Types & Scenarios": {
                    questions: {
                        "Is Go Lah! suitable for solo travellers, families, and groups?": "Yes! You can specify your group type during planning and Go Lah! will adjust the itinerary accordingly.",
                        "Is Go Lah! beginner-friendly?": "Yes. The interface is designed to be simple and accessible for all users.",
                        "Can I plan a trip for elderly travellers or young kids?": "Yes. The itinerary can be adjusted for accessibility, pace, and age-appropriate activities."
                    }
                },
                "🎁 Extra Features": {
                    questions: {
                        "Can I share my itinerary?": "Yes. You can download and share your plan as a PDF with your travel group.",
                        "Can I follow or view itineraries made by others?": "Yes, you will be able to view itineraries made by others—if they have set them as public.",
                        "Is there a community or forum for Go Lah! users?": "Not yet, but a community space is being considered.",
                        "Can I export my itinerary to Google Calendar?": "Not currently, but integration with calendar apps is on the roadmap."
                    }
                }
            };

            const chatToggleButton = document.getElementById('chatbot-icon');
            const chatWindow = document.getElementById('chatbot-popup');
            const header = document.getElementById('chatbot-header');
            const messageContainer = document.getElementById('message-container');
            const categoryButtonsContainer = document.getElementById('category-buttons-container');
            const questionButtonsContainer = document.getElementById('question-buttons-container');
            const backButton = document.getElementById('back-button');
            const backButtonWrapper = document.getElementById('back-button-wrapper');

            let currentView = 'categories';
            let currentCategory = null;

            function addMessage(text, sender) {
                const messageDiv = document.createElement('div');
                messageDiv.classList.add('chat-bubble', sender);
                messageDiv.textContent = text;
                messageContainer.appendChild(messageDiv);
                messageContainer.scrollTop = messageContainer.scrollHeight;
            }

            function renderCategories() {
                messageContainer.innerHTML = '';
                addMessage("Hello! How can I assist you with Go Lah! today? Please choose a category:", "bot");

                questionButtonsContainer.classList.add('hidden');
                backButtonWrapper.classList.add('hidden');

                categoryButtonsContainer.classList.remove('hidden');
                categoryButtonsContainer.innerHTML = '';

                Object.keys(chatData).forEach(category => {
                    const button = document.createElement('button');
                    button.classList.add('question-btn');
                    button.textContent = category;
                    button.addEventListener('click', () => handleCategoryClick(category));
                    categoryButtonsContainer.appendChild(button);
                });

                currentView = 'categories';
                currentCategory = null;
            }

            function renderQuestions(categoryName) {
                currentCategory = categoryName;

                messageContainer.innerHTML = '';
                addMessage(`You selected: ${categoryName}`, 'user');

                categoryButtonsContainer.classList.add('hidden');
                categoryButtonsContainer.innerHTML = '';

                questionButtonsContainer.classList.remove('hidden');
                backButtonWrapper.classList.remove('hidden');
                questionButtonsContainer.innerHTML = '';

                const questions = chatData[categoryName].questions;
                if (Object.keys(questions).length > 0) {
                    addMessage(`Great! Here are some common questions about "${categoryName}":`, "bot");
                    Object.keys(questions).forEach(question => {
                        const button = document.createElement('button');
                        button.classList.add('question-btn');
                        button.textContent = question;
                        button.addEventListener('click', () => handleQuestionClick(question));
                        questionButtonsContainer.appendChild(button);
                    });
                }

                currentView = 'questions';
            }

            function renderAnswer(question) {
                addMessage(question, 'user');
                backButtonWrapper.classList.remove('hidden');

                setTimeout(() => {
                    const answer = chatData[currentCategory].questions[question];
                    if (answer) {
                        addMessage(answer, 'bot');
                    }
                    addMessage("Is there anything else I can help you with? You can use the back button or close the chat.", "bot");
                    currentView = 'answer';
                }, 700);
            }

            function handleCategoryClick(categoryName) {
                renderQuestions(categoryName);
            }

            function handleQuestionClick(question) {
                renderAnswer(question);
            }

            chatToggleButton.addEventListener('click', () => {
                chatWindow.classList.toggle('open');
                if (chatWindow.classList.contains('open')) {
                    renderCategories();
                }
            });

            header.addEventListener('click', () => {
                chatWindow.classList.remove('open');
            });

            backButton.addEventListener('click', () => {
                renderCategories();
            });
        });
    </script>

</body>
</html>