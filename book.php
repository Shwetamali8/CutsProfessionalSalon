<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dependent Dropdown</title>
</head>
<body>

    <label for="main-service">Select Main Service:</label>
    <select id="main-service" onchange="updateSubservices()">
        <option value="" disabled selected>Select a Service</option>
        <option value="hair">Hair Services</option>
        <option value="skin">Skin Care</option>
        <option value="nails">Nail Care</option>
    </select>

    <label for="sub-service">Select Subservice:</label>
    <select id="sub-service">
        <option value="" disabled selected>Select a Subservice</option>
    </select>

    <script>
        // Subservice options based on the main service
        const subservices = {
            hair: ["Haircut", "Hair Coloring", "Keratin Treatment"],
            skin: ["Facial", "Skin Polishing", "Massage"],
            nails: ["Manicure", "Pedicure", "Nail Art"]
        };

        function updateSubservices() {
            let mainService = document.getElementById("main-service").value;
            let subServiceDropdown = document.getElementById("sub-service");

            // Clear previous options
            subServiceDropdown.innerHTML = '<option value="" disabled selected>Select a Subservice</option>';

            // Add new options based on the selection
            if (mainService in subservices) {
                subservices[mainService].forEach(sub => {
                    let option = document.createElement("option");
                    option.value = sub.toLowerCase();
                    option.textContent = sub;
                    subServiceDropdown.appendChild(option);
                });
            }
        }
    </script>

</body>
</html>
