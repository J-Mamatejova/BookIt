
class ServiceManager {
    constructor() {
        this.services = [];
        this.selectedServices = new Map();
        this.cardsElement = document.querySelector("#service-cards");
        this.searchInput = document.querySelector("#service-search");
        this.citySelect = document.querySelector("#city");
        this.providerSelect = document.querySelector("#provider-filter");
        this.priceSelect = document.querySelector("#price");
        this.sortSelect = document.querySelector("#service-sort");
        this.noResults = document.querySelector("#no-results");
        this.resultsCount = document.querySelector("#results-count");
        this.selectedList = document.querySelector("#selected-service-list");
        this.selectedIds = document.querySelector("#selected-service-ids");
        this.emptyMessage = document.querySelector("#selection-empty");
        this.init();
    }

    init() {
        const dataElement = document.querySelector("#service-data");
        if (!dataElement) {
            return;
        }

        this.services = JSON.parse(dataElement.textContent);
        this.registerEvents();
        this.updateResults();
        this.updateSelection();
    }

    registerEvents() {
        document.querySelector("#search-form").addEventListener("submit", (event) => {
            event.preventDefault();
            this.updateResults();
        });
        this.searchInput.addEventListener("input", () => this.updateResults());
        this.citySelect.addEventListener("change", () => this.updateResults());
        this.providerSelect.addEventListener("change", () => this.updateResults());
        this.priceSelect.addEventListener("change", () => this.updateResults());
        this.sortSelect.addEventListener("change", () => this.updateResults());
        document.querySelector("#apply-filters").addEventListener("click", () => this.updateResults());
        document.querySelector("#clear-filters").addEventListener("click", () => this.clearFilters());
        this.selectedList.addEventListener("click", (event) => this.handleRemoveClick(event));
    }

    clearFilters() {
        this.searchInput.value = "";
        this.citySelect.value = "all";
        this.providerSelect.value = "all";
        this.priceSelect.value = "all";
        this.sortSelect.value = "name-asc";
        this.updateResults();
    }

    getFilteredServices() {
        const searchText = this.searchInput.value.toLowerCase().trim();
        const city = this.citySelect.value;
        const providerId = this.providerSelect.value;
        const priceRange = this.priceSelect.value;

        const filtered = this.services.filter((service) => {
            const matchesName = service.name.toLowerCase().includes(searchText);
            const matchesCity = city === "all" || service.city === city;
            const matchesProvider = providerId === "all" || String(service.providerId) === providerId;
            const matchesPrice = this.matchesPriceRange(service.price, priceRange);
            return matchesName && matchesCity && matchesProvider && matchesPrice;
        });

        return filtered.sort((first, second) => this.compareServices(first, second));
    }

    matchesPriceRange(price, priceRange) {
        if (priceRange === "under25") {
            return price < 25;
        }
        if (priceRange === "25to50") {
            return price >= 25 && price <= 50;
        }
        if (priceRange === "over50") {
            return price > 50;
        }
        return true;
    }

    compareServices(first, second) {
        const sortType = this.sortSelect.value;
        if (sortType === "price-asc") {
            return first.price - second.price;
        }
        if (sortType === "price-desc") {
            return second.price - first.price;
        }
        if (sortType === "duration-asc") {
            return first.duration - second.duration;
        }
        return first.name.localeCompare(second.name, "sk");
    }

    updateResults() {
        const visibleServices = this.getFilteredServices();
        this.cardsElement.textContent = "";

        visibleServices.forEach((service) => {
            const card = this.createServiceCard(service);
            this.cardsElement.appendChild(card);
        });

        this.noResults.hidden = visibleServices.length !== 0;
        this.resultsCount.textContent =
            `Zobrazených ${visibleServices.length} zo ${this.services.length} služieb`;
    }

    createServiceCard(service) {
        const card = document.createElement("article");
        card.className = "card";

        const placeholder = document.createElement("div");
        placeholder.className = "placeholder";
        const placeholderText = document.createElement("span");
        placeholderText.textContent = "Fotografia služby";
        placeholder.appendChild(placeholderText);

        const body = document.createElement("div");
        body.className = "card-body";

        const category = document.createElement("div");
        category.className = "card-category";
        category.textContent = service.providerName;

        const title = document.createElement("h3");
        title.textContent = service.name;

        const address = document.createElement("div");
        address.className = "card-address";
        address.textContent = [service.address, service.city].filter(Boolean).join(", ");

        const description = document.createElement("p");
        description.className = "availability";
        description.textContent = service.description;

        const price = document.createElement("div");
        price.className = "card-price";
        const duration = document.createElement("span");
        duration.textContent = `${service.duration} min`;
        const priceText = document.createElement("strong");
        priceText.textContent = `${service.price.toFixed(2)} €`;
        price.appendChild(duration);
        price.appendChild(priceText);

        const button = document.createElement("button");
        button.type = "button";
        button.className = "button";
        button.dataset.id = String(service.id);
        button.textContent = this.selectedServices.has(String(service.id))
            ? "Vybrané"
            : "Vybrať službu";
        button.disabled = this.selectedServices.has(String(service.id));
        button.addEventListener("click", () => this.selectService(service));

        body.appendChild(category);
        body.appendChild(title);
        body.appendChild(address);
        body.appendChild(description);
        body.appendChild(price);
        body.appendChild(button);
        card.appendChild(placeholder);
        card.appendChild(body);
        return card;
    }

    selectService(service) {
        const id = String(service.id);
        if (!this.selectedServices.has(id)) {
            this.selectedServices.set(id, service);
        }
        this.updateSelection();
        this.updateResults();
    }

    handleRemoveClick(event) {
        const button = event.target.closest(".remove-service");
        if (!button) {
            return;
        }
        this.selectedServices.delete(button.dataset.id);
        this.updateSelection();
        this.updateResults();
    }

    updateSelection() {
        this.selectedList.textContent = "";
        this.selectedIds.textContent = "";
        let totalPrice = 0;
        let totalDuration = 0;

        this.selectedServices.forEach((service, id) => {
            totalPrice += service.price;
            totalDuration += service.duration;
            this.selectedList.appendChild(this.createSelectedItem(service));
            const input = document.createElement("input");
            input.type = "hidden";
            input.name = "serviceIds[]";
            input.value = id;
            this.selectedIds.appendChild(input);
        });

        document.querySelector("#selected-count").textContent =
            String(this.selectedServices.size);
        document.querySelector("#selected-price").textContent =
            `${totalPrice.toLocaleString("sk-SK", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            })} €`;
        document.querySelector("#selected-duration").textContent =
            `${totalDuration} min`;
        this.emptyMessage.hidden = this.selectedServices.size !== 0;
    }

    createSelectedItem(service) {
        const item = document.createElement("div");
        item.className = "selected-service-item";

        const details = document.createElement("span");
        details.textContent =
            `${service.name} – ${service.price.toFixed(2)} € / ${service.duration} min`;

        const removeButton = document.createElement("button");
        removeButton.type = "button";
        removeButton.className = "remove-service";
        removeButton.dataset.id = String(service.id);
        removeButton.textContent = "Odobrať";

        item.appendChild(details);
        item.appendChild(removeButton);
        return item;
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const roleSelect = document.querySelector("#role");
    const providerFields = document.querySelector("#provider-fields");
    if (roleSelect && providerFields) {
        const requiredFields = providerFields.querySelectorAll("[data-provider-required]");
        const updateProviderFields = () => {
            const isProvider = roleSelect.value === "provider";
            providerFields.hidden = !isProvider;
            requiredFields.forEach((field) => {
                field.required = isProvider;
            });
        };
        roleSelect.addEventListener("change", updateProviderFields);
        updateProviderFields();
    }

    if (document.querySelector("#service-data")) {
        new ServiceManager();
    }
});
