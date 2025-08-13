document.addEventListener('DOMContentLoaded', function () {
    const gigTitlesEl = document.getElementById('gig-titles');
    const gigDescriptionsEl = document.getElementById('gig-descriptions');
    const serviceNamesEl = document.getElementById('service-names');
    const generateBtn = document.getElementById('generate-btn');
    const clearBtn = document.getElementById('clear-btn');
    const loadingSpinner = document.getElementById('loading-spinner');
    const resultPreview = document.getElementById('result-preview');
    const jsonOutput = document.getElementById('json-output');
    const stylishTextBox = document.getElementById('stylish-text-box');
    const stylishOutput = document.getElementById('stylish-output');
    const scoreDashboard = document.getElementById('score-dashboard');
    const seoScoreEl = document.getElementById('seo-score');
    const attractivenessScoreEl = document.getElementById('attractiveness-score');
    const conversionScoreEl = document.getElementById('conversion-score');

    // Load saved inputs
    gigTitlesEl.value = localStorage.getItem('gigTitles') || '';
    gigDescriptionsEl.value = localStorage.getItem('gigDescriptions') || '';
    serviceNamesEl.value = localStorage.getItem('serviceNames') || '';

    // Save inputs on change
    gigTitlesEl.addEventListener('input', () => localStorage.setItem('gigTitles', gigTitlesEl.value));
    gigDescriptionsEl.addEventListener('input', () => localStorage.setItem('gigDescriptions', gigDescriptionsEl.value));
    serviceNamesEl.addEventListener('input', () => localStorage.setItem('serviceNames', serviceNamesEl.value));

    clearBtn.addEventListener('click', () => {
        gigTitlesEl.value = '';
        gigDescriptionsEl.value = '';
        serviceNamesEl.value = '';
        localStorage.removeItem('gigTitles');
        localStorage.removeItem('gigDescriptions');
        localStorage.removeItem('serviceNames');
    });

    generateBtn.addEventListener('click', async () => {
        const gigTitles = gigTitlesEl.value.trim().split('\n').filter(line => line.trim() !== '');
        const gigDescriptions = gigDescriptionsEl.value.trim().split('\n').filter(line => line.trim() !== '');
        const serviceNames = serviceNamesEl.value.trim().split('\n').filter(line => line.trim() !== '');

        if (gigTitles.length < 5 || gigDescriptions.length < 5 || serviceNames.length < 5) {
            alert('Please provide at least 5 samples for each field.');
            return;
        }

        // Show loading spinner and hide previous results
        loadingSpinner.classList.remove('hidden');
        resultPreview.classList.add('hidden');
        stylishTextBox.classList.add('hidden');
        scoreDashboard.classList.add('hidden');

        const formData = new FormData();
        formData.append('action', 'generate_fiverr_gig');
        formData.append('gig_titles', gigTitlesEl.value);
        formData.append('gig_descriptions', gigDescriptionsEl.value);
        formData.append('service_names', serviceNamesEl.value);

        try {
            const response = await fetch(ajaxurl, {
                method: 'POST',
                body: formData,
            });

            const data = await response.json();

            if (!data.success) {
                throw new Error(data.data.message);
            }

            displayResults(data.data);

        } catch (error) {
            alert(`An error occurred: ${error.message}`);
        } finally {
            // Hide loading spinner
            loadingSpinner.classList.add('hidden');
        }
    });

    function displayResults(data) {
        // Pretty print JSON
        jsonOutput.textContent = JSON.stringify(data, null, 2);
        resultPreview.classList.remove('hidden');

        // Clear previous stylish output
        stylishOutput.innerHTML = '';

        // Profile Description
        stylishOutput.appendChild(createSection('Profile Description', data.profile_description));

        // Gig Title
        stylishOutput.appendChild(createSection('Gig Title', data.gig_title));

        // Gig Description
        stylishOutput.appendChild(createSection('Gig Description', data.gig_description));

        // FAQs
        const faqsContainer = document.createElement('div');
        const faqsTitle = document.createElement('h3');
        faqsTitle.className = 'text-xl font-semibold';
        faqsTitle.textContent = 'FAQs';
        faqsContainer.appendChild(faqsTitle);
        data.faqs.forEach(faq => {
            const faqEl = document.createElement('div');
            faqEl.innerHTML = `<p class="font-semibold">${faq.question}</p><p>${faq.answer}</p>`;
            faqsContainer.appendChild(faqEl);
        });
        stylishOutput.appendChild(faqsContainer);

        // Tags
        stylishOutput.appendChild(createSection('Tags', data.tags.join(', ')));

        // Pricing Packages
        const pricingContainer = document.createElement('div');
        const pricingTitle = document.createElement('h3');
        pricingTitle.className = 'text-xl font-semibold';
        pricingTitle.textContent = 'Pricing Packages';
        pricingContainer.appendChild(pricingTitle);
        const packagesGrid = document.createElement('div');
        packagesGrid.className = 'grid grid-cols-1 md:grid-cols-3 gap-4';
        for (const [level, details] of Object.entries(data.pricing_packages)) {
            const packageEl = document.createElement('div');
            packageEl.className = 'border p-4 rounded-lg';
            packageEl.innerHTML = `
                <h4 class="font-bold text-lg">${details.title} - ${details.price}</h4>
                <ul class="list-disc list-inside">
                    ${details.features.map(f => `<li>${f}</li>`).join('')}
                </ul>
            `;
            packagesGrid.appendChild(packageEl);
        }
        pricingContainer.appendChild(packagesGrid);
        stylishOutput.appendChild(pricingContainer);


        stylishTextBox.classList.remove('hidden');

        // Display scores
        seoScoreEl.innerHTML = createScoreBar('SEO', data.scores.seo);
        attractivenessScoreEl.innerHTML = createScoreBar('Attractiveness', data.scores.attractiveness);
        conversionScoreEl.innerHTML = createScoreBar('Conversion', data.scores.conversion);
        scoreDashboard.classList.remove('hidden');
    }

    function createSection(title, content) {
        const section = document.createElement('div');
        const titleEl = document.createElement('h3');
        titleEl.className = 'text-xl font-semibold';
        titleEl.textContent = title;
        const contentEl = document.createElement('p');
        contentEl.textContent = content;
        section.appendChild(titleEl);
        section.appendChild(contentEl);
        return section;
    }

    function createScoreBar(label, score) {
        const percentage = score || 0;
        return `
            <div class="mb-1 text-base font-medium">${label}</div>
            <div class="w-full bg-gray-200 rounded-full h-2.5">
                <div class="bg-blue-600 h-2.5 rounded-full" style="width: ${percentage}%"></div>
            </div>
            <div class="text-right text-sm">${percentage}%</div>
        `;
    }
});
