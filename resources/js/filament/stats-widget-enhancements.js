// Save as: resources/js/filament/stats-widget-enhancements.js

document.addEventListener('DOMContentLoaded', function() {
    initializeStatsWidgets();

    // Re-initialize after Livewire updates
    document.addEventListener('livewire:load', function() {
        initializeStatsWidgets();
    });

    document.addEventListener('livewire:update', function() {
        initializeStatsWidgets();
    });
});

function initializeStatsWidgets() {
    const statCards = document.querySelectorAll('.interactive-stat-card');

    statCards.forEach(card => {
        // Remove existing handlers to prevent duplicates
        card.removeEventListener('mouseenter', handleCardHover);
        card.removeEventListener('mouseleave', handleCardLeave);

        // Add interactive effects
        card.addEventListener('mouseenter', handleCardHover);
        card.addEventListener('mouseleave', handleCardLeave);

        // Apply initial animation
        animateCard(card);
    });
}

function handleCardHover(event) {
    const card = event.currentTarget;
    card.style.transform = 'translateY(-5px)';
    card.style.boxShadow = '0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)';

    // Show tooltip if data exists
    if (card.dataset.tooltip) {
        showTooltip(card, JSON.parse(card.dataset.tooltip));
    }

    // Highlight chart
    const chartElement = card.querySelector('.filament-stats-overview-widget-chart');
    if (chartElement) {
        chartElement.style.opacity = '1';
        chartElement.style.transform = 'scale(1.05)';
    }
}

function handleCardLeave(event) {
    const card = event.currentTarget;
    card.style.transform = 'translateY(0)';
    card.style.boxShadow = '';

    // Hide tooltip
    hideTooltip();

    // Return chart to normal
    const chartElement = card.querySelector('.filament-stats-overview-widget-chart');
    if (chartElement) {
        chartElement.style.opacity = '0.8';
        chartElement.style.transform = 'scale(1)';
    }
}

function showTooltip(card, tooltipData) {
    // Remove any existing tooltips
    hideTooltip();

    // Create tooltip element
    const tooltip = document.createElement('div');
    tooltip.id = 'stats-tooltip';
    tooltip.className = 'stats-tooltip';

    // Create tooltip content
    tooltip.innerHTML = `
        <h3>${tooltipData.title}</h3>
        <div class="tooltip-content">
            ${Object.entries(tooltipData.data).map(([key, value]) =>
                `<div class="tooltip-row">
                    <span class="tooltip-label">${key}:</span>
                    <span class="tooltip-value">${value}</span>
                </div>`
            ).join('')}
        </div>
    `;

    // Add hourly chart if data exists
    if (tooltipData.hourlyData) {
        const chartContainer = document.createElement('div');
        chartContainer.className = 'hourly-chart';
        tooltip.appendChild(chartContainer);

        // We would render a mini-chart here with the hourly data
        // This is simplified for the example
        const hourlyDataValues = Object.values(tooltipData.hourlyData);
        const maxValue = Math.max(...hourlyDataValues);

        chartContainer.innerHTML = `
            <div class="chart-title">Hourly Distribution</div>
            <div class="chart-bars">
                ${hourlyDataValues.map((value, index) => {
                    const height = maxValue > 0 ? (value / maxValue * 100) : 0;
                    return `<div class="chart-bar" style="height: ${height}%" title="Hour ${index}: ${value} reservations"></div>`;
                }).join('')}
            </div>
            <div class="chart-labels">
                <span>00:00</span>
                <span>12:00</span>
                <span>23:00</span>
            </div>
        `;
    }

    // Position the tooltip
    const rect = card.getBoundingClientRect();
    tooltip.style.top = `${rect.top + window.scrollY + rect.height}px`;
    tooltip.style.left = `${rect.left + window.scrollX}px`;

    // Add to document
    document.body.appendChild(tooltip);

    // Animate in
    setTimeout(() => {
        tooltip.style.opacity = '1';
        tooltip.style.transform = 'translateY(0)';
    }, 10);
}

function hideTooltip() {
    const tooltip = document.getElementById('stats-tooltip');
    if (tooltip) {
        tooltip.style.opacity = '0';
        tooltip.style.transform = 'translateY(-10px)';
        setTimeout(() => {
            tooltip.remove();
        }, 300);
    }
}

function animateCard(card) {
    // Add entrance animation
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';

    setTimeout(() => {
        card.style.transition = 'all 0.5s ease-out';
        card.style.opacity = '1';
        card.style.transform = 'translateY(0)';
    }, 100 + Math.random() * 300); // Staggered animation
}