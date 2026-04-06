

document.addEventListener('DOMContentLoaded', function () {

     
    // Event listener for the product dropdown
    document.getElementById('product').addEventListener('change', function () {
        // Clear existing model options and optgroups
        let modelDropdown = document.getElementById('models');
        modelDropdown.innerHTML = '';
       
        // Get the selected product value
        let selectedProduct = this.value;

        if (selectedProduct === 'all') {
            // Fetch and load models from all JSON files
            const productCategories = ['oxygen_nitrogen_plants', 'dissolve_acetylene_plants', 'co2_plants', 'liquid_tanks', 'gas_cylinders', 'nitrous_oxide_plant'];

            productCategories.forEach(category => {
                fetch('constant/' + category.toLowerCase() + '.json')
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        // Set the dynamic label for the optgroup
                        let newOptgroup = document.createElement('optgroup');
                        newOptgroup.label = data.categoryLabel;

                        // Populate the model dropdown with options
                        data.models.forEach(function (model) {
                            let option = document.createElement('option');
                            option.value = model.id;
                            if (model.purity !== undefined) {
                                option.text = model.name + " Purity: " + model.purity;
                            } else if(model.capacity !== undefined) {
                                // Fallback to displaying capacity if purity is undefined
                                option.text = model.name + " Capacity: " + model.capacity + "Kg/hr";
                            } else {
                                // Fallback to displaying name only if purity and capacity is undefined
                                option.text = model.name;
                            }
                            newOptgroup.appendChild(option);
                        });

                        modelDropdown.appendChild(newOptgroup);
                    })
                    .catch(error => console.error('Error fetching JSON:', error));
            });
        } else {
            // Fetch and load models from the corresponding JSON file
            fetch('constant/' + selectedProduct.toLowerCase() + '.json')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    // Set the dynamic label for the optgroup
                    let optgroup = document.createElement('optgroup');
                    optgroup.label = data.categoryLabel;

                    // Populate the model dropdown with options
                    data.models.forEach(function (model) {
                        let option = document.createElement('option');
                        option.value = model.id;
                        if (model.purity !== undefined) {
                            option.text = model.name + " Purity: " + model.purity;
                        } else if(model.capacity !== undefined) {
                                // Fallback to displaying capacity if purity is undefined
                                option.text = model.name + " Capacity: " + model.capacity + "Kg/hr";
                            } else {
                                // Fallback to displaying name only if purity and capacity is undefined
                                option.text = model.name;
                            }
                        optgroup.appendChild(option);
                    });

                    modelDropdown.appendChild(optgroup);
                })
                .catch(error => console.error('Error fetching JSON:', error));
        }
    });
});

