
const navbar = document.querySelector(".navbar");
const alertBox = document.getElementById("customAlert");
const alertTitle = document.getElementById("alertTitle");
const alertMessage = document.getElementById("alertMessage");
const revealItems = document.querySelectorAll(".reveal");
let alertTimer;

function showAlert(title, message) {
    alertTitle.textContent = title;
    alertMessage.textContent = message;
    alertBox.classList.add("show");
    clearTimeout(alertTimer);
    alertTimer = setTimeout(() => alertBox.classList.remove("show"), 3600);
}

function updateNavbar() {
    navbar.classList.toggle("scrolled", window.scrollY > 20);
}

const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add("visible");
            observer.unobserve(entry.target);
        }
    });
}, {
    threshold: 0.16
});

revealItems.forEach((item, index) => {
    item.style.setProperty("--delay", (index % 4) * 90 + "ms");
    observer.observe(item);
});

function formatCurrency(value) {
    return "$" + Number(value || 0).toFixed(2);
}

function getBillingLabel(paymentTypeValue) {
    return billingOptions[paymentTypeValue]?.label || paymentTypeValue.replace(/[-_]/g, " ").replace(/\b\w/g, (
        letter) => letter.toUpperCase());
}

function getBillingPeriod(paymentTypeValue) {
    if (billingOptions[paymentTypeValue]?.period) {
        return billingOptions[paymentTypeValue].period;
    }

    return getBillingLabel(paymentTypeValue).toLowerCase();
}

function getAvailablePaymentTypes(plan) {
    const planPrices = plan.plan_prices || {};
    const availableTypes = Object.keys(planPrices).filter((type) => {
        const priceGroup = planPrices[type];
        return Array.isArray(priceGroup) ? priceGroup.length > 0 : Boolean(priceGroup);
    });

    if (!availableTypes.length && plan.payment_type) {
        availableTypes.push(plan.payment_type);
    }

    return billingOrder
        .filter((type) => availableTypes.includes(type))
        .concat(availableTypes.filter((type) => !billingOrder.includes(type)));
}

function renderPaymentOptions(plan, initialType) {
    const availableTypes = getAvailablePaymentTypes(plan);
    const fallbackType = initialType || plan.payment_type || availableTypes[0] || "monthly";

    if (!availableTypes.length) {
        availableTypes.push(fallbackType);
    }

    const selectedType = availableTypes.includes(fallbackType) ? fallbackType : availableTypes[0];

    paymentType.innerHTML = availableTypes
        .map((type) => '<option value="' + type + '">' + getBillingLabel(type) + '</option>')
        .join("");
    paymentType.value = selectedType;
    return selectedType;
}

function getPlanPrice(plan, paymentTypeValue) {
    const planPrices = plan.plan_prices || {};
    const priceGroup = planPrices[paymentTypeValue] || [];
    const priceObject = Array.isArray(priceGroup) ? priceGroup[0] : priceGroup;

    if (priceObject && priceObject.price !== undefined) {
        return Number(priceObject.price);
    }

    if (paymentTypeValue === "monthly") {
        return Number(plan.price || 0);
    }

    return Number(plan.price || 0) * (billingOptions[paymentTypeValue]?.months || 1);
}

function getPlanPriceObject(plan, paymentTypeValue) {
    const priceGroup = (plan.plan_prices || {})[paymentTypeValue] || [];
    return Array.isArray(priceGroup) ? priceGroup[0] : priceGroup;
}

function getPlanFeatures(plan) {
    return Array.isArray(plan.features) ?
        plan.features.map((feature) => feature.short_desc).filter(Boolean) :
        [];
}

function updatePlanTotal() {
    if (!selectedPlan) return;
    const billing = billingOptions[paymentType.value];
    const total = getPlanPrice(selectedPlan, paymentType.value);
    const priceObject = getPlanPriceObject(selectedPlan, paymentType.value);

    planMonthlyPrice.textContent = formatCurrency(total);
    planPricePeriod.textContent = "/" + getBillingPeriod(paymentType.value);
    paymentTotal.textContent = formatCurrency(total);
    paymentNote.textContent = billing?.note || "Billed as selected.";
    paypalButton.dataset.planId = selectedPlan.id || "";
    paypalButton.dataset.planPriceId = priceObject?.id || "";
    paypalButton.dataset.paypalPlanId = priceObject?.paypal_plan_id || "";
    paypalButton.dataset.paymentType = paymentType.value;
    paypalButton.dataset.amount = total;
}

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function openPlanModal(planId, initialPaymentType) {
    selectedPlan = planData[String(planId)];
    if (!selectedPlan) return;

    const features = getPlanFeatures(selectedPlan);
    const initialType = renderPaymentOptions(selectedPlan, initialPaymentType || selectedPlan.payment_type);
    const initialPrice = getPlanPrice(selectedPlan, initialType);

    planModalTitle.textContent = selectedPlan.name;
    planModalDescription.textContent = selectedPlan.short_desc || "Plan details will appear here.";
    planMonthlyPrice.textContent = formatCurrency(initialPrice);
    planPricePeriod.textContent = "/" + getBillingPeriod(initialType);
    planFeatureList.innerHTML = features
        .map((feature) => '<li><i class="bi bi-check-circle-fill"></i>' + feature + '</li>')
        .join("");
    checkoutName.value = "";
    checkoutEmail.value = "";
    checkoutPhone.value = "";
    updatePlanTotal();
    planModal.show();
}

document.querySelectorAll(".purchase-btn").forEach((button) => {
    button.addEventListener("click", () => openPlanModal(button.dataset.planId, button.dataset.primaryPaymentType));
});

paymentType.addEventListener("change", updatePlanTotal);


const checkUser = async (email)=>{

    try {
        
        const response = await fetch(`/check-user?email=${encodeURIComponent(email)}`);
    
    
        if (!response.ok) {
            throw new Error("Failed to check user");
        }

        const data =  await response.json();


        if (data.exists) {
            showAlert("Error", "An account with this email already exists. Please login instead.");
            paypalButton.innerHTML = `Start Now For Free`;
            paypalButton.disabled = false;
    
    
            return false;
        }

        return true;

    } catch (error) {
        console.error(error);

        showAlert("Error", 'Unable to verify your email at the moment. Please try again.')

        paypalButton.innerHTML = `Start Now For Free`;
        paypalButton.disabled = false;
    
        return false;
    }
}

paypalButton.addEventListener("click", async () => {
    const planId = paypalButton.dataset.planId;
    const selectedPaymentType = paypalButton.dataset.paymentType;
    const email = checkoutEmail.value.trim();
    const name = checkoutName.value.trim();
    const phone = checkoutPhone.value.trim();


    
    if (!planId || !selectedPaymentType) {
        showAlert("Invalid Plan", "Please select a valid plan and payment type.");
        return;
    }


    if (!name) {
        checkoutEmail.focus();
        showAlert("Email Required", "Please enter name.");
        return;
    }

    if (!email || !isValidEmail(email)) {
        checkoutEmail.focus();
        showAlert("Email Required", "Please enter a valid email address.");
        return;
    }

    if (!phone) {
        checkoutPhone.focus();
        showAlert("Phone Required", "Please enter your phone number.");
        return;
    }

    const params = new URLSearchParams({
        plan_id: planId,
        type: selectedPaymentType,
        name,
        email,
        phone
    });

    
    
    paypalButton.innerHTML = "Processing.....";
    paypalButton.disabled = true;


    // use ajax to check if user already exists or not : 

    const canUserProceed = await checkUser(email);

    if (!canUserProceed) {
        return false;
    }
    else{
        window.location.href = "/paypal/subscribe?" + params.toString();
    }

});



document.querySelectorAll(".nav-link, .navbar .btn").forEach((link) => {
    link.addEventListener("click", () => {
        const menu = document.getElementById("mainNav");
        const navCollapse = bootstrap.Collapse.getInstance(menu);
        if (navCollapse && menu.classList.contains("show")) {
            navCollapse.hide();
        }
    });
});

// function switchGlobalBilling(type) {
//     // toggle buttons ka active state update
//     document.querySelectorAll("#globalBillingToggle .billing-toggle-btn").forEach((btn) => {
//         btn.classList.toggle("active", btn.dataset.type === type);
//     });

//     // har package card update
//     document.querySelectorAll(".package-col").forEach((col) => {
//         const pkgId = col.dataset.planId;
//         const prices = JSON.parse(col.dataset.prices || "{}");
//         const features = JSON.parse(col.dataset.features || "{}");

//         const priceEl = document.getElementById("price-" + pkgId);
//         const periodEl = document.getElementById("period-" + pkgId);
//         const featuresEl = document.getElementById("features-" + pkgId);
//         const btn = col.querySelector(".purchase-btn");

//         const price = prices[type];

//         if (price !== undefined && price !== null) {
//             priceEl.textContent = "$" + Number(price).toFixed(2);
//             periodEl.textContent = "/" + type.replace(/_/g, " ");
//             btn.disabled = false;
//             btn.textContent = "Select " + btn.closest(".package-card").querySelector("h3").textContent;
//             btn.dataset.primaryPaymentType = type;
//         } else {
//             priceEl.textContent = "N/A";
//             periodEl.textContent = "";
//             btn.disabled = true;
//             btn.textContent = "Not available";
//         }

//         featuresEl.innerHTML = (features[type] || [])
//             .map((name) => '<li><i class="bi bi-check-circle-fill"></i> ' + name + '</li>')
//             .join("");
//     });
// }


// new code 

// const columnAccents = ["#0ea5b7", "#8b3fd9", "#f97316", "#2563eb", "#111827"];
const columnAccents = ["#e50914"];


function loadPlanTableData() {
    const raw = document.getElementById("planTableData");
    return raw ? JSON.parse(raw.textContent) : { defaultType: "monthly", packages: [] };
}

function buildFeatureRows(packages, type) {
    const seen = new Set();
    const rows = [];
    


    packages.forEach((pkg) => {
        (pkg.features[type] || []).forEach((name) => {
            if (!seen.has(name)) {
                seen.add(name);
                rows.push(name);
            }
        });
    });
    return rows;
}

// function renderPlanTable(type) {
//     const data = loadPlanTableData();

//     console.log('data : ', data);
//     console.log('type : ', type);
    
//     const packages = data.packages;
//     const rows = buildFeatureRows(packages, type);
//     const wrapper = document.getElementById("planComparisonWrapper");

//     const colsTemplate = "240px repeat(" + packages.length + ", minmax(160px, 1fr))";

//     const headerCells = packages.map((pkg, i) => {
//         const priceRow = pkg.prices[type][0]; 
//         const price = priceRow.price;
//         const priceHtml = price !== undefined && price !== null
//             ? '<strong>$' + Number(price).toFixed(2) + '</strong><span> /' + type.replace(/_/g, " ") + '</span>'
//             : '<strong>N/A</strong>';
//         const disabled = (price === undefined || price === null) ? "disabled" : "";
//         const popularClass = pkg.popular ? "popular" : "";
//         const popularTag = pkg.popular ? '<div class="popular-tag">Most Popular</div>' : "";

//         return '<div class="plan-header-cell ' + popularClass + '" style="--col-accent:' + columnAccents[i % columnAccents.length] + '">' +
//             popularTag +
//             '<h3>' + pkg.name + '</h3>' +
//             (pkg.tagline ? '<p class="text-muted" style="font-size:12px;margin-bottom:0;">' + pkg.tagline + '</p>' : '') +
//             '<div class="plan-header-price">' + priceHtml + '</div>' +
//             '<button class="btn purchase-btn" data-plan-id="' + pkg.id + '" data-primary-payment-type="' + type + '" ' + disabled + '>' +
//             (disabled ? "Not available" : "Get Started") +
//             '</button>' +
//         '</div>';
//     }).join("");

//     const bodyRows = rows.map((featureName, idx) => {
//         const cells = packages.map((pkg) => {
//             const has = (pkg.features[type] || []).includes(featureName);
//             return '<div class="plan-cell">' + (has ? '<i class="bi bi-check-circle-fill"></i>' : "") + '</div>';
//         }).join("");

//         return '<div class="plan-table-row">' +
//             '<div class="plan-row-label"><span class="plan-row-index">' + String(idx + 1).padStart(2, "0") + '</span>' + featureName + '</div>' +
//             cells +
//         '</div>';
//     }).join("");

//     wrapper.innerHTML =
//         '<div class="plan-table" style="--plan-cols: ' + colsTemplate + '">' +
//             '<div class="plan-table-header"><div class="plan-label-cell">Plans &amp; features</div>' + headerCells + '</div>' +
//             bodyRows +
//         '</div>';

//     // re-bind purchase buttons freshly rendered
//     wrapper.querySelectorAll(".purchase-btn").forEach((button) => {
//         button.addEventListener("click", () => openPlanModal(button.dataset.planId, button.dataset.primaryPaymentType));
//     });
// }

// function switchGlobalBilling(type) {
//     document.querySelectorAll("#globalBillingToggle .billing-toggle-btn").forEach((btn) => {
//         btn.classList.toggle("active", btn.dataset.type === type);
//     });
//     renderPlanTable(type);
// }

function renderPlanTable(type) {
    const data = loadPlanTableData();

    const packages = data.packages || [];
    const wrapper = document.getElementById("planComparisonWrapper");

    if (!wrapper || !packages.length) {
        return;
    }

    // Flatten all packages and their prices into separate columns
    const planColumns = [];

    packages.forEach((pkg) => {
        const prices = pkg.prices?.[type] || [];

        prices.forEach((priceRow) => {
            planColumns.push({
                packageId: pkg.id,
                packageName: pkg.name,
                tagline: pkg.tagline,
                popular: pkg.popular,
                priceId: priceRow.id,
                price: priceRow.price,
                days: priceRow.days,
                features: priceRow.features || []
            });
        });
    });

    if (!planColumns.length) {
        wrapper.innerHTML = '<div class="alert alert-info">No plans available for this billing period.</div>';
        return;
    }

    // Get unique features across all price tiers
    const rows = [
        ...new Set(
            planColumns.flatMap(plan => plan.features)
        )
    ];

    const colsTemplate =
        "240px repeat(" + planColumns.length + ", minmax(160px, 1fr))";

    // Header columns
    const headerCells = planColumns.map((plan, i) => {
        const price = plan.price;

        const priceHtml =
            price !== undefined && price !== null
                ? '<strong>$' + Number(price).toFixed(2) + '</strong>' +
                  '<span> /' + type.replace(/_/g, " ") + '</span>'
                : '<strong>N/A</strong>';

        const disabled =
            price === undefined || price === null
                ? "disabled"
                : "";

        const popularClass = plan.popular ? "popular" : "";

        const popularTag = plan.popular
            ? '<div class="popular-tag">Most Popular</div>'
            : "";

        return `
            <div class="plan-header-cell ${popularClass}"
                 style="--col-accent:${columnAccents[i % columnAccents.length]}">

                ${popularTag}

                <h3>${escapeHtml(plan.packageName)}</h3>

                ${plan.tagline
                    ? `<p class="text-muted" style="font-size:12px;margin-bottom:0;">
                        ${escapeHtml(plan.tagline)}
                       </p>`
                    : ""
                }

                <div class="plan-header-price">
                    ${priceHtml}
                </div>

                <button class="btn purchase-btn"
                    data-plan-id="${plan.packageId}"
                    data-plan-price-id="${plan.priceId}"
                    data-primary-payment-type="${type}"
                    ${disabled}>

                    ${disabled ? "Not available" : "Start now for Free"}

                </button>
            </div>
        `;
    }).join("");

    // Feature rows
    const bodyRows = rows.map((featureName, idx) => {

        const cells = planColumns.map((plan) => {

            const has = plan.features.includes(featureName);

            return `
                <div class="plan-cell">
                    ${has
                        ? '<i class="bi bi-check-circle-fill"></i>'
                        : ''
                    }
                </div>
            `;
        }).join("");

        return `
            <div class="plan-table-row">

                <div class="plan-row-label">
                    <span class="plan-row-index">
                        ${String(idx + 1).padStart(2, "0")}
                    </span>

                    ${escapeHtml(featureName)}
                </div>

                ${cells}

            </div>
        `;
    }).join("");

    // Same existing UI structure
    wrapper.innerHTML = `
        <div class="plan-table" style="--plan-cols:${colsTemplate}">

            <div class="plan-table-header">

                <div class="plan-label-cell">
                    Plans &amp; features
                </div>

                ${headerCells}

            </div>

            ${bodyRows}

        </div>
    `;

    // Bind purchase buttons
    wrapper.querySelectorAll(".purchase-btn").forEach((button) => {

        button.addEventListener("click", () => {

            openPlanModal(
                button.dataset.planId,
                button.dataset.primaryPaymentType,
                button.dataset.planPriceId
            );

        });

    });
}


// document.addEventListener("DOMContentLoaded", () => {
//     const data = loadPlanTableData();
//     if (data.packages.length) {
//         renderPlanTable(data.defaultType);
//     }
// });

updateNavbar();
window.addEventListener("scroll", updateNavbar);


