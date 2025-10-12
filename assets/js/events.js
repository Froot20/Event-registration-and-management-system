// Events filtering and search functionality

class EventFilter {
    constructor() {
        this.searchInput = document.querySelector('#event-search');
        this.eventList = document.querySelectorAll('.event-item');
        this.noResultsMsg = this.createNoResultsElement();
        this.init();
    }

    init() {
        if (!this.searchInput) return;

        // Add search input to the page
        const searchContainer = document.createElement('div');
        searchContainer.className = 'search-container';
        searchContainer.style.marginBottom = '20px';
        
        const searchLabel = document.createElement('label');
        searchLabel.htmlFor = 'event-search';
        searchLabel.textContent = 'Search Events:';
        searchLabel.style.display = 'block';
        searchLabel.style.marginBottom = '8px';
        
        searchContainer.appendChild(searchLabel);
        searchContainer.appendChild(this.searchInput);
        
        const eventListContainer = document.querySelector('.event-list');
        if (eventListContainer) {
            eventListContainer.parentNode.insertBefore(searchContainer, eventListContainer);
        }

        // Bind events
        this.searchInput.addEventListener('input', this.debounce(this.filterEvents.bind(this), 300));
    }

    filterEvents() {
        const searchTerm = this.searchInput.value.toLowerCase();
        let hasVisibleEvents = false;

        this.eventList.forEach(event => {
            const title = event.querySelector('h3')?.textContent.toLowerCase() || '';
            const description = event.querySelector('p')?.textContent.toLowerCase() || '';
            const date = event.querySelector('.date')?.textContent.toLowerCase() || '';
            
            if (title.includes(searchTerm) || 
                description.includes(searchTerm) || 
                date.includes(searchTerm)) {
                event.style.display = '';
                hasVisibleEvents = true;
            } else {
                event.style.display = 'none';
            }
        });

        // Show/hide no results message
        if (!hasVisibleEvents && searchTerm) {
            this.showNoResults();
        } else {
            this.hideNoResults();
        }
    }

    createNoResultsElement() {
        const div = document.createElement('div');
        div.className = 'no-results';
        div.style.textAlign = 'center';
        div.style.padding = '20px';
        div.style.color = '#666';
        div.textContent = 'No events found matching your search.';
        div.style.display = 'none';
        return div;
    }

    showNoResults() {
        const eventList = document.querySelector('.event-list');
        if (eventList && !document.querySelector('.no-results')) {
            eventList.parentNode.insertBefore(this.noResultsMsg, eventList.nextSibling);
        }
        this.noResultsMsg.style.display = 'block';
    }

    hideNoResults() {
        this.noResultsMsg.style.display = 'none';
    }

    debounce(func, wait) {
        let timeout;
        return (...args) => {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }
}

// Initialize event filtering when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new EventFilter();
});