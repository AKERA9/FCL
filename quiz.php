<?php
include ('menu.php');
?>
<style>

        /* Quiz Container - This should be placed below your menu.php output */
        .quiz-container {
            padding: 10px 30px;
            border-radius: 10px;
            max-width: 900px; /* Slightly wider for better layout */
            width: 100%;
			color:black;
            margin: 40px auto; /* Centered with some top/bottom margin */
            text-align: center;
            box-sizing: border-box;
            overflow: hidden; /* Clear floats / prevent content overflow */
            position: relative; /* For animations if added */
        }

        /* Hidden Class for Steps */
        .quiz-step {
            display: none;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease-out, transform 0.5s ease-out;
        }

        .quiz-step.active {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        /* Headings */
        h1 {
            font-size: 3.8em;
            margin-bottom: 25px;
            font-weight: 700;
        }

        h2 {
            color: #DC143C; /* FCL Red */
            font-size: 2.2em;
            margin-bottom: 35px;
            font-weight: 600;
        }

        h3 {
             color: #333;
             font-size: 1.8em;
             margin-bottom: 15px;
             font-weight: 600;
        }


        /* Paragraphs */
        p {
            font-size: 1.15em;
            color: #555;
            margin-bottom: 30px;
        }

        /* Buttons */
        .button{
			display: inline-block;
			padding: 15px 35px;
			font-size: 1.0em;
			font-weight: bold;
			color: #ffffff;
			background-color: #e31e24;
			border: none;
			border-radius: 8px;
			cursor: pointer;
			text-decoration: none;
			transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
			letter-spacing: 0.5px;
		}

        .button:hover {
            background-color: #A00F2B; /* Darker Red on hover */
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
        }

        .button:active {
            transform: translateY(0);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        /* Quiz Step 1 - Image (if retained) */
        .step1-image-container {
            margin-top: 40px;
            margin-bottom: 40px;
            max-height: 300px; /* Constrain image height */
            overflow: hidden; /* Hide overflow */
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .step1-image {
				width: 60%;
				height: auto;
				display: block;
				margin: auto;
				border-radius: 10px;
			}

        /* Radio Button Options (Questions) */
        .radio-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); /* Responsive grid */
            gap: 20px;
            margin-bottom: 45px;
            justify-content: center; /* Center items in grid */
        }

        .radio-option-label {
            display: flex; /* Use flexbox for alignment */
            align-items: center; /* Vertically align text and input */
            justify-content: center; /* Center content horizontally */
            background-color: #fff;
            border: 2px solid #DAA520; /* Golden border */
            border-radius: 30px; /* More rounded */
            padding: 15px 25px;
            cursor: pointer;
            font-size: 1.15em;
            color: #333;
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease, transform 0.2s ease;
            position: relative;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            font-weight: 500;
        }

        .radio-option-label:hover {
            background-color: #FFFCE0; /* Very light golden hover */
            border-color: #B8860B; /* Darker Golden on hover */
            transform: translateY(-2px);
        }

        .radio-option-label input[type="radio"] {
            display: none; /* Hide default radio button */
        }

        .radio-option-label input[type="radio"]:checked + span {
            background-color: #DC143C; /* FCL Red when checked */
            color: #ffffff;
            border-color: #DC143C;
            padding: 15px 25px; /* Keep padding consistent */
            border-radius: 30px; /* Keep border-radius consistent */
            display: block; /* Ensure it takes full space */
            box-shadow: inset 0 0 10px rgba(0, 0, 0, 0.2); /* Inner shadow for checked state */
        }

        /* For the text inside the custom radio button */
        .radio-option-label span {
            display: block;
            flex-grow: 1; /* Allow text to take available space */
            text-align: center; /* Center text */
            transition: background-color 0.3s ease, color 0.3s ease;
            border-radius: 30px; /* Ensure rounded corners on span */
        }


        /* Next Button (Step 2 & 3) */
        .next-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: none;
            border: none;
            color: #DC143C; /* FCL Red */
            font-size: 1.25em;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s ease, transform 0.2s ease;
            margin-top: 20px;
            text-transform: uppercase;
        }

        .next-button:hover {
            color: #A00F2B; /* Darker Red on hover */
            transform: translateX(5px);
        }

        .next-button .arrow {
            font-size: 1.8em;
            line-height: 1; /* Align arrow vertically */
        }

        /* Quiz Step 3 - Results */
        .results-section {
            padding-top: 20px;
        }

        .bonus-tip {
            background-color: #FFD700; /* Golden for bonus tip */
            color: #333;
            padding: 15px 25px;
            border-radius: 8px;
            display: inline-block;
            margin-bottom: 30px;
            font-weight: bold;
            font-size: 1.4em;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .bonus-tip span {
            color: #DC143C; /* Red for the "Bonus Tip!" text */
            margin-right: 10px;
        }

        .recommendation-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 30px;
            background-color: #fefefe;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .recommendation-image {
            max-width: 90%;
            height: auto;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .recommendation-text {
            font-size: 1.2em;
            color: #444;
            margin-bottom: 30px;
            line-height: 1.7;
            text-align: left; /* Align text left within its container */
            max-width: 700px;
        }

        .contact-button {
            background-color: #DAA520; /* Golden for contact button */
            color: #ffffff;
            padding: 15px 40px;
            font-size: 1.3em;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .contact-button:hover {
            background-color: #B8860B; /* Darker Golden */
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
        }

        /* Footer / Disclaimer */
        .quiz-footer {
            margin-top: 40px;
            font-size: 0.9em;
            color: #888;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }


        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .quiz-container {
                padding: 30px 20px;
                margin: 20px auto;
            }
            h1 {
                font-size: 2.2em;
            }
            h2 {
                font-size: 1.8em;
            }
            .button, .contact-button {
                padding: 12px 25px;
                font-size: 1.1em;
            }
            .radio-options {
                grid-template-columns: 1fr; /* Stack options on smaller screens */
                gap: 15px;
            }
            .radio-option-label {
                padding: 12px 20px;
                font-size: 1em;
            }
            .bonus-tip {
                font-size: 1.2em;
                padding: 12px 20px;
            }
            .recommendation-image {
                max-width: 95%;
            }
            .recommendation-text {
                font-size: 1.1em;
            }
        }
    </style>

    <div class="quiz-container">

        <div id="step1" class="quiz-step active">
            <h1>Ready to Find Your Perfect Wire Match?</h1>
            <p>Answer a few quick questions to get personalized wiring recommendations for your home or project!</p>
                <img src="img/p212.png" alt="FCL Wires and Cables" class="step1-image"><br>
            <button class="button" onclick="nextStep(2)">LET'S PLAY!</button>
        </div>

        <div id="step2" class="quiz-step">
            <h2>Question 1: What type of building are you wiring?</h2>
            <div class="radio-options">
                <label class="radio-option-label">
                    <input type="radio" name="buildingType" value="residential">
                    <span>Residential Home</span>
                </label>
                <label class="radio-option-label">
                    <input type="radio" name="buildingType" value="commercial">
                    <span>Commercial Space (Office/Shop)</span>
                </label>
                <label class="radio-option-label">
                    <input type="radio" name="buildingType" value="industrial">
                    <span>Industrial Facility</span>
                </label>
                <label class="radio-option-label">
                    <input type="radio" name="buildingType" value="others">
                    <span>Other / Not Sure Yet</span>
                </label>
            </div>
            <button class="next-button" onclick="nextStep(3)">
                NEXT <span class="arrow">&rarr;</span>
            </button>
        </div>

        <div id="step3" class="quiz-step">
            <h2>Question 2: What is your primary concern for your wiring project?</h2>
            <div class="radio-options">
                <label class="radio-option-label">
                    <input type="radio" name="concern" value="safety_durability">
                    <span>Safety & Long-term Durability</span>
                </label>
                <label class="radio-option-label">
                    <input type="radio" name="concern" value="energy_efficiency">
                    <span>Energy Efficiency & Savings</span>
                </label>
                <label class="radio-option-label">
                    <input type="radio" name="concern" value="cost_effectiveness">
                    <span>Cost-Effectiveness & Budget</span>
                </label>
                <label class="radio-option-label">
                    <input type="radio" name="concern" value="future_proofing">
                    <span>Future-proofing & Smart Home Ready</span>
                </label>
            </div>
            <button class="next-button" onclick="nextStep(4)">
                GET MY RECOMMENDATION <span class="arrow">&rarr;</span>
            </button>
        </div>

        <div id="step4" class="quiz-step results-section">
            <p style="font-size: 1.4em; color: #DC143C; font-weight: bold; margin-bottom: 15px;">CONGRATULATIONS!</p>
            <h2>Your FCL Wiring Recommendation Is Here!</h2>
            <div class="bonus-tip">
                <span>⚡️ Bonus Tip!</span> Get Expert Advice Directly From FCL!
            </div>

            <div class="recommendation-content">
                <img src="https://via.placeholder.com/600x350/DC143C/FFFFFF?text=FCL+Housing+Wire+Recommendation" alt="FCL Housing Wire" class="recommendation-image">

                <h3 id="recommendationTitle"></h3>
                <p id="recommendationText" class="recommendation-text"></p>

                <button class="button contact-button" onclick="contactFCL()">
                    GET FREE CONSULTATION
                </button>
            </div>
            <p class="quiz-footer">
                *This recommendation is for informational purposes only. For precise requirements, always consult with a certified electrician and our FCL experts.
            </p>
        </div>

    </div>

    <script>
        let currentStep = 1;
        const totalSteps = 4; // Including the results step

        function showStep(stepNumber) {
            // Hide all steps and remove active class
            document.querySelectorAll('.quiz-step').forEach(step => {
                step.classList.remove('active');
            });
            // Show the requested step and add active class
            const targetStep = document.getElementById('step' + stepNumber);
            if (targetStep) {
                targetStep.classList.add('active');
                currentStep = stepNumber;
            }
        }

        function nextStep(targetStepNumber) {
            if (currentStep === 2) {
                const selectedBuildingType = document.querySelector('input[name="buildingType"]:checked');
                if (!selectedBuildingType) {
                    alert('Please select a building type before proceeding.');
                    return;
                }
            } else if (currentStep === 3) {
                const selectedConcern = document.querySelector('input[name="concern"]:checked');
                if (!selectedConcern) {
                    alert('Please select your primary concern before getting your recommendation.');
                    return;
                }
                // If we are moving to the results page, generate the recommendation
                generateRecommendation();
            }
            showStep(targetStepNumber);
        }

        function generateRecommendation() {
            const buildingType = document.querySelector('input[name="buildingType"]:checked')?.value;
            const concern = document.querySelector('input[name="concern"]:checked')?.value;

            const recommendationTitle = document.getElementById('recommendationTitle');
            const recommendationText = document.getElementById('recommendationText');

            let title = "Your Ideal FCL Wiring Solution!";
            let text = "Based on your choices, FCL Wire & Cable has the perfect solution for you. We recommend exploring our range of wires that offer ";

            if (buildingType === "residential") {
                if (concern === "safety_durability") {
                    title = "For Your Safe & Durable Home, We Recommend:";
                    text += "superior fire resistance and robust insulation, ensuring maximum safety and long-term durability for your family's peace of mind. Look for our Flame Retardant Low Smoke (FRLS) or Halogen-Free Flame Retardant (HFFR) wires.";
                } else if (concern === "energy_efficiency") {
                    title = "For Energy-Efficient Homes, We Recommend:";
                    text += "high-grade copper conductors and optimal insulation to minimize energy loss, helping you save on electricity bills. Our low-resistance wires are designed for efficiency.";
                } else if (concern === "cost_effectiveness") {
                    title = "Smart Wiring for Your Budget-Friendly Home:";
                    text += "reliable performance at an economical price point, without compromising on essential safety standards. Our standard residential wiring solutions offer great value.";
                } else if (concern === "future_proofing") {
                    title = "Future-Ready Wiring for Your Smart Home:";
                    text += "advanced wiring solutions that support higher data transfer rates and multiple smart devices, ensuring your home is ready for tomorrow's technology. Consider our high-performance data cables and robust power wires.";
                } else {
                     title = "FCL Standard Residential Wire Recommendation:";
                     text += "our versatile and reliable standard housing wires, perfect for all general residential applications, ensuring safety and performance.";
                }
            } else if (buildingType === "commercial") {
                if (concern === "safety_durability") {
                    title = "Robust Wiring for Commercial Reliability:";
                    text += "heavy-duty, fire-resistant wires with enhanced insulation, crucial for high-traffic commercial environments where safety and continuous operation are paramount. Our FRLS and FRLSH wires are ideal.";
                } else if (concern === "energy_efficiency") {
                    title = "Efficient Wiring for Commercial Savings:";
                    text += "wires designed for high load capacity and minimal energy dissipation, helping businesses reduce operational costs and meet energy regulations. Explore our XLPE insulated cables.";
                } else if (concern === "cost_effectiveness") {
                     title = "Value-Driven Commercial Wiring Solutions:";
                     text += "a balance of performance and cost-efficiency for your commercial projects, providing dependable wiring that fits your budget without cutting corners on safety.";
                } else if (concern === "future_proofing") {
                     title = "Scalable Wiring for Modern Businesses:";
                     text += "flexible and expandable wiring systems that can adapt to evolving technological needs and future office layouts, supporting advanced IT infrastructure and smart building systems.";
                } else {
                    title = "FCL General Commercial Wiring Recommendation:";
                    text += "our versatile range of wires suitable for diverse commercial applications, balancing safety, durability, and cost-efficiency for your business needs.";
                }
            } else if (buildingType === "industrial") {
                 if (concern === "safety_durability") {
                    title = "Industrial Strength for Extreme Safety:";
                    text += "highly robust wires designed to withstand harsh industrial conditions, extreme temperatures, and chemical exposure, ensuring maximum safety and operational uptime. Our armored and specialized industrial cables are built for this.";
                } else if (concern === "energy_efficiency") {
                    title = "Optimized Industrial Power Efficiency:";
                    text += "high-capacity cables with superior conductivity to minimize power loss in heavy machinery and industrial processes, contributing to significant energy savings. Our high-voltage and low-loss cables are key.";
                } else if (concern === "cost_effectiveness") {
                     title = "Economical Industrial Wiring Solutions:";
                     text += "durable and high-performing wires that offer long-term reliability and minimize maintenance costs, providing excellent value for industrial installations.";
                } else if (concern === "future_proofing") {
                     title = "Adaptable Wiring for Industry 4.0:";
                     text += "scalable and modular wiring systems that can integrate seamlessly with automation, IoT, and smart factory technologies, preparing your facility for the next generation of industrial operations.";
                } else {
                    title = "FCL Robust Industrial Wire Recommendation:";
                    text += "our heavy-duty and resilient wires, engineered to meet the demanding requirements of industrial environments, providing unmatched performance and safety.";
                }
            }
            else { // 'Others' or general fallback
                title = "FCL General Wiring Recommendation:";
                text += "our comprehensive range of high-quality wires suitable for various general and specialized applications. We recommend our versatile FRLS wires for enhanced safety in any setting.";
            }

            recommendationTitle.textContent = title;
            recommendationText.textContent = text + " Contact our experts today for a free consultation tailored to your specific project needs!";
        }

        function contactFCL() {
            // In a real scenario, this would redirect to a contact page or open a modal
            alert("Redirecting to FCL Wire & Cable Contact Us page for a FREE Consultation! (Demo Action)");
            // window.location.href = "your_contact_page_url_here.html"; // Replace with your actual contact page URL
        }

        // Initialize quiz to first step on page load
        document.addEventListener('DOMContentLoaded', () => {
            showStep(1);
        });
    </script>
<?php
include ('footer.php');
?>