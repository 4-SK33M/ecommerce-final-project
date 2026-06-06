 function loadCities() {
            var parishSelect = document.getElementById("parish");
            var citySelect = document.getElementById("city");
            var selectedParish = parishSelect.value;

            // Clear existing options
            citySelect.innerHTML = '<option value="" selected disabled>Select City</option>';

            // Add new options based on the selected parish
            if (selectedParish === "clarendon") {
                addCityOption(citySelect, "May Pen");
                addCityOption(citySelect, "Frankfield");
            } else if (selectedParish === "hanover") {
                addCityOption(citySelect, "Lucea");
                addCityOption(citySelect, "Sandy Bay");
            } else if (selectedParish === "kingston_st_andrew") {
                addCityOption(citySelect, "Kingston");
                addCityOption(citySelect, "Half Way Tree");
            } else if (selectedParish === "manchester") {
                addCityOption(citySelect, "Mandeville");
                addCityOption(citySelect, "Christiana");
            } else if (selectedParish === "portland") {
                addCityOption(citySelect, "Port Antonio");
                addCityOption(citySelect, "Buff Bay");
            } else if (selectedParish === "st_ann") {
                addCityOption(citySelect, "St. Ann's Bay");
                addCityOption(citySelect, "Ocho Rios");
            } else if (selectedParish === "st_catherine") {
                addCityOption(citySelect, "Spanish Town");
                addCityOption(citySelect, "Portmore");
            } else if (selectedParish === "st_elizabeth") {
                addCityOption(citySelect, "Black River");
                addCityOption(citySelect, "Santa Cruz");
            } else if (selectedParish === "st_james") {
                addCityOption(citySelect, "Montego Bay");
            } else if (selectedParish === "st_mary") {
                addCityOption(citySelect, "Port Maria");
                addCityOption(citySelect, "Annotto Bay");
            } else if (selectedParish === "st_thomas") {
                addCityOption(citySelect, "Morant Bay");
                addCityOption(citySelect, "Yallahs");
            } else if (selectedParish === "trelawny") {
                addCityOption(citySelect, "Falmouth");
                addCityOption(citySelect, "Clark's Town");
            } else if (selectedParish === "westmoreland") {
                addCityOption(citySelect, "Savanna-la-Mar");
                addCityOption(citySelect, "Grange Hill");
            }

        }

        function addCityOption(select, cityName) {
            var option = document.createElement("option");
            option.value = cityName.toLowerCase().replace(" ", "_"); // Convert city name to lowercase and replace spaces with underscores
            option.text = cityName;
            select.add(option);
        }