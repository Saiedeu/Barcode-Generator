/**
 * Professional Barcode Generator - JavaScript Functions
 * 
 * @package BARCG
 * @author Saieed Rahman
 * @version 1.0.0
 */

// Format help texts
const formatHelpTexts = {
    EAN13: "Enter 12 or 13 digits (the last digit is a check digit)",
    EAN8: "Enter 7 or 8 digits (the last digit is a check digit)",
    UPC: "Enter 11 or 12 digits (the last digit is a check digit)",
    ISBN: "Enter 10 or 13 digits (ISBN format)",
    ITF14: "Enter 14 digits",
    CODE39: "Enter numbers, uppercase letters, and special characters (- . $ / + % space)",
    MSI: "Enter numbers only",
    pharmacode: "Enter a number between 3 and 131070",
    codabar: "Enter numbers and special characters (- $ : / . +)",
    CODE128: "Enter any text or numbers",
    auto: "Enter data for automatic format detection"
};

// Format validators
const formatValidators = {
    EAN13: (data) => /^\d{12,13}$/.test(data),
    EAN8: (data) => /^\d{7,8}$/.test(data),
    UPC: (data) => /^\d{11,12}$/.test(data),
    ISBN: (data) => /^\d{10}$/.test(data) || /^\d{13}$/.test(data),
    ITF14: (data) => /^\d{14}$/.test(data),
    pharmacode: (data) => !isNaN(data) && Number(data) >= 3 && Number(data) <= 131070,
    codabar: (data) => /^[0-9\-$:\/+.]+$/.test(data),
    MSI: (data) => /^\d+$/.test(data),
    CODE39: (data) => /^[0-9A-Z\-.$\/+%\s]+$/.test(data),
    CODE128: () => true
};

// Auto-detect format based on input
function detectFormat(data) {
    if (/^\d{13}$/.test(data)) return "EAN13";
    if (/^\d{8}$/.test(data)) return "EAN8";
    if (/^\d{12}$/.test(data)) return "UPC";
    if (/^\d{10}$/.test(data)) return "ISBN";
    if (/^\d{14}$/.test(data)) return "ITF14";
    if (/^[0-9\-$:\/+.]+$/.test(data) && data.length <= 20) return "codabar";
    if (/^\d+$/.test(data) && data.length <= 15) return "MSI";
    if (/^[0-9A-Z\-.$\/+%\s]+$/.test(data) && data.length <= 43) return "CODE39";
    return "CODE128";
}

// Validate input based on format
function validateInput(data, format) {
    if (format === "auto") {
        return true;
    }
    return formatValidators[format] ? formatValidators[format](data) : true;
}

// Update format help text
function updateFormatHelp() {
    const formatSelect = document.getElementById("barcodeFormat").value;
    const formatHelp = document.getElementById("formatHelp");
    
    formatHelp.textContent = formatHelpTexts[formatSelect] || "";
    
    // Validate current input when format changes
    validateCurrentInput();
}

// Validate input as user types
function validateCurrentInput() {
    const data = document.getElementById("barcodeData").value.trim();
    const formatSelect = document.getElementById("barcodeFormat").value;
    const validationMessage = document.getElementById("validationMessage");
    
    if (!data) {
        validationMessage.classList.add('hidden');
        return;
    }
    
    const actualFormat = formatSelect === "auto" ? detectFormat(data) : formatSelect;
    
    if (!validateInput(data, actualFormat)) {
        validationMessage.textContent = `Invalid input for ${actualFormat} format. ${formatHelpTexts[actualFormat]}`;
        validationMessage.classList.remove('hidden');
    } else {
        validationMessage.classList.add('hidden');
    }
}

// Update color from text input
function updateColorFromText(type) {
    if (type === 'bar') {
        const textInput = document.getElementById('barColorText');
        const colorInput = document.getElementById('barColor');
        colorInput.value = textInput.value;
    } else if (type === 'bg') {
        const textInput = document.getElementById('bgColorText');
        const colorInput = document.getElementById('bgColor');
        colorInput.value = textInput.value;
    }
    updateBarcodePreview();
}

// Update barcode preview
function updateBarcodePreview() {
    const data = document.getElementById("barcodeData").value.trim();
    if (!data) return;
    
    generateBarcode();
}

// Generate barcode
function generateBarcode() {
    const data = document.getElementById("barcodeData").value.trim();
    const productName = document.getElementById("productName").value.trim();
    const formatSelect = document.getElementById("barcodeFormat");
    const selectedFormat = formatSelect.value;
    const validationMessage = document.getElementById("validationMessage");
    const barcodePreview = document.getElementById("barcodePreview");
    const barcodeContainer = document.getElementById("barcodeContainer");
    const downloadSection = document.getElementById("downloadSection");
    const productNameDisplay = document.getElementById("productNameDisplay");
    
    // Get customization options
    const width = parseFloat(document.getElementById("barcodeWidth").value);
    const height = parseInt(document.getElementById("barcodeHeight").value);
    const displayText = document.getElementById("displayText").checked;
    const barColor = document.getElementById("barColor").value;
    const bgColor = document.getElementById("transparentBg").checked ? "transparent" : document.getElementById("bgColor").value;
    const textSize = parseInt(document.getElementById("textSize").value);

    // Hide validation messages
    validationMessage.classList.add('hidden');

    if (!data) {
        validationMessage.textContent = "Please enter barcode data";
        validationMessage.classList.remove('hidden');
        return;
    }

    const actualFormat = selectedFormat === "auto" ? detectFormat(data) : selectedFormat;

    // Validate input format
    if (!validateInput(data, actualFormat)) {
        validationMessage.textContent = `Invalid input for ${actualFormat} format. ${formatHelpTexts[actualFormat]}`;
        validationMessage.classList.remove('hidden');
        return;
    }

    try {
        // Update product name display
        productNameDisplay.textContent = productName || '';
        
        // Clear previous barcode
        document.getElementById("barcode").innerHTML = '';

        // Map formats to JsBarcode supported formats
        const formatMapping = {
            'EAN8': 'EAN8',
            'EAN13': 'EAN13', 
            'UPC': 'UPC',
            'CODE128': 'CODE128',
            'CODE39': 'CODE39',
            'ITF14': 'ITF14',
            'MSI': 'MSI',
            'pharmacode': 'pharmacode',
            'codabar': 'codabar',
            'ISBN': 'EAN13' // ISBN uses EAN13 format
        };
        
        const jsFormat = formatMapping[actualFormat] || 'CODE128';
        
        // Special handling for ISBN - convert to EAN13
        let processedData = data;
        if (actualFormat === 'ISBN' && data.length === 10) {
            // Convert ISBN-10 to ISBN-13 (EAN13)
            processedData = '978' + data.substring(0, 9);
            // Calculate check digit for EAN13
            let sum = 0;
            for (let i = 0; i < 12; i++) {
                sum += parseInt(processedData[i]) * (i % 2 === 0 ? 1 : 3);
            }
            const checkDigit = (10 - (sum % 10)) % 10;
            processedData += checkDigit;
        }
        
        // Generate new barcode
        JsBarcode("#barcode", processedData, {
            format: jsFormat,
            displayValue: displayText,
            lineColor: barColor,
            width: width,
            height: height,
            margin: 10,
            background: bgColor,
            fontSize: textSize,
            font: "Inter, system-ui",
            textMargin: 8
        });

        // Show barcode and hide placeholder
        barcodePreview.classList.add('hidden');
        barcodeContainer.classList.remove('hidden');
        downloadSection.classList.remove('hidden');
        
        // Add fade-in animation
        barcodeContainer.classList.add('fade-in');
        
        // Track barcode generation
        trackBarcodeGeneration(actualFormat);
        
    } catch (e) {
        validationMessage.textContent = 'Error generating barcode: ' + e.message;
        validationMessage.classList.remove('hidden');
        
        // Hide barcode and show placeholder
        barcodeContainer.classList.add('hidden');
        barcodePreview.classList.remove('hidden');
        downloadSection.classList.add('hidden');
    }
}

// Download barcode as image
function downloadBarcode() {
    const downloadBtn = document.getElementById("downloadBtn");
    const statusMessage = document.getElementById("statusMessage");
    const svg = document.getElementById("barcode");
    const productName = document.getElementById("productName").value.trim();
    const barcodeData = document.getElementById("barcodeData").value.trim();
    const formatSelect = document.getElementById("barcodeFormat");
    const actualFormat = formatSelect.value === "auto" ? detectFormat(barcodeData) : formatSelect.value;
    
    // Show loading state
    const originalBtnContent = downloadBtn.innerHTML;
    downloadBtn.innerHTML = '<div class="spinner"></div>';
    downloadBtn.disabled = true;
    
    try {
        // Convert SVG to canvas with higher resolution
        const svgData = new XMLSerializer().serializeToString(svg);
        const scale = 4; // Scaling factor for high resolution
        const canvas = document.createElement("canvas");
        const ctx = canvas.getContext("2d");
        
        // Create image from SVG
        const img = new Image();
        const svgBlob = new Blob([svgData], { type: "image/svg+xml;charset=utf-8" });
        const url = URL.createObjectURL(svgBlob);
        
        img.onload = function() {
            // Get SVG dimensions
            const svgWidth = img.width;
            const svgHeight = img.height;
            
            // Set canvas dimensions with scaling for high resolution
            const extraHeight = productName ? 40 : 20;
            canvas.width = svgWidth * scale;
            canvas.height = (svgHeight + extraHeight) * scale;
            
            // Scale the context for higher resolution
            ctx.scale(scale, scale);
            
            // Fill background
            const backgroundColor = document.getElementById("transparentBg").checked ? 
                "transparent" : document.getElementById("bgColor").value;
            
            if (backgroundColor !== "transparent") {
                ctx.fillStyle = backgroundColor;
                ctx.fillRect(0, 0, canvas.width / scale, canvas.height / scale);
            }
            
            // Add product name if present
            if (productName) {
                ctx.font = "bold 18px Inter, system-ui";
                ctx.fillStyle = document.getElementById("barColor").value;
                ctx.textAlign = "center";
                ctx.fillText(productName, svgWidth / 2, 25);
            }
            
            // Draw barcode
            ctx.drawImage(img, 0, productName ? 35 : 10);
            
            // Create downloadable image
            canvas.toBlob((blob) => {
                const imgUrl = URL.createObjectURL(blob);
                
                // Create download link
                const downloadLink = document.createElement("a");
                downloadLink.href = imgUrl;
                downloadLink.download = `barcode-${actualFormat}-${productName || barcodeData || 'generated'}.png`;
                
                // Trigger download
                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);
                
                // Clean up
                URL.revokeObjectURL(imgUrl);
                URL.revokeObjectURL(url);
                
                // Show success message
                statusMessage.classList.remove('hidden');
                statusMessage.textContent = "High-quality barcode successfully downloaded!";
                statusMessage.className = "text-center text-sm font-medium status-success";
                
                // Reset button state
                downloadBtn.innerHTML = originalBtnContent;
                downloadBtn.disabled = false;
            }, 'image/png', 1.0);
        };
        
        img.onerror = function() {
            throw new Error("Failed to load SVG image");
        };
        
        img.src = url;
        
    } catch (error) {
        console.error("Download error:", error);
        
        // Show error message
        statusMessage.classList.remove('hidden');
        statusMessage.textContent = "Failed to download barcode. Please try again.";
        statusMessage.className = "text-center text-sm font-medium status-error";
        
        // Reset button state
        downloadBtn.innerHTML = originalBtnContent;
        downloadBtn.disabled = false;
    }
}

// Copy barcode to clipboard
function copyBarcodeToClipboard() {
    const copyBtn = document.getElementById("copyBtn");
    const statusMessage = document.getElementById("statusMessage");
    const svg = document.getElementById("barcode");
    
    // Show loading state
    const originalBtnContent = copyBtn.innerHTML;
    copyBtn.innerHTML = '<div class="spinner"></div>';
    copyBtn.disabled = true;
    
    try {
        // Convert SVG to canvas
        const svgData = new XMLSerializer().serializeToString(svg);
        const scale = 2;
        const canvas = document.createElement("canvas");
        const ctx = canvas.getContext("2d");
        
        // Create image from SVG
        const img = new Image();
        const svgBlob = new Blob([svgData], { type: "image/svg+xml;charset=utf-8" });
        const url = URL.createObjectURL(svgBlob);
        
        img.onload = function() {
            // Set canvas dimensions
            canvas.width = img.width * scale;
            canvas.height = img.height * scale;
            
            // Scale the context
            ctx.scale(scale, scale);
            
            // Fill background if not transparent
            const backgroundColor = document.getElementById("transparentBg").checked ? 
                "transparent" : document.getElementById("bgColor").value;
            
            if (backgroundColor !== "transparent") {
                ctx.fillStyle = backgroundColor;
                ctx.fillRect(0, 0, canvas.width / scale, canvas.height / scale);
            }
            
            // Draw barcode
            ctx.drawImage(img, 0, 0);
            
            // Get image data as blob
            canvas.toBlob(async (blob) => {
                try {
                    // Create a new ClipboardItem
                    const clipboardItem = new ClipboardItem({ "image/png": blob });
                    
                    // Write to clipboard
                    await navigator.clipboard.write([clipboardItem]);
                    
                    // Show success message
                    statusMessage.classList.remove('hidden');
                    statusMessage.textContent = "Barcode copied to clipboard!";
                    statusMessage.className = "text-center text-sm font-medium status-success";
                } catch (err) {
                    console.error("Clipboard write error:", err);
                    
                    // Show error message
                    statusMessage.classList.remove('hidden');
                    statusMessage.textContent = "Failed to copy barcode. Try downloading instead.";
                    statusMessage.className = "text-center text-sm font-medium status-error";
                } finally {
                    // Reset button state
                    copyBtn.innerHTML = originalBtnContent;
                    copyBtn.disabled = false;
                    
                    // Clean up
                    URL.revokeObjectURL(url);
                }
            }, 'image/png', 1.0);
        };
        
        img.onerror = function() {
            throw new Error("Failed to load SVG image");
        };
        
        img.src = url;
        
    } catch (error) {
        console.error("Copy error:", error);
        
        // Show error message
        statusMessage.classList.remove('hidden');
        statusMessage.textContent = "Failed to copy barcode. Try downloading instead.";
        statusMessage.className = "text-center text-sm font-medium status-error";
        
        // Reset button state
        copyBtn.innerHTML = originalBtnContent;
        copyBtn.disabled = false;
    }
}

// Track barcode generation
function trackBarcodeGeneration(barcodeType) {
    fetch('', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `track_barcode=1&barcode_type=${encodeURIComponent(barcodeType)}`
    }).catch(err => console.error('Tracking error:', err));
}

// Tab switching functionality
function switchTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.add('hidden');
    });
    
    // Remove active class from all tab buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('tab-active');
        btn.classList.add('text-gray-600', 'dark:text-gray-300');
    });
    
    // Show selected tab content
    document.getElementById(`${tabName}-tab`).classList.remove('hidden');
    
    // Add active class to selected tab button
    const activeBtn = document.querySelector(`[data-tab="${tabName}"]`);
    activeBtn.classList.add('tab-active');
    activeBtn.classList.remove('text-gray-600', 'dark:text-gray-300');
}

// Toggle mobile menu
function toggleMobileMenu() {
    const mobileMenu = document.getElementById('mobile-menu');
    mobileMenu.classList.toggle('hidden');
}

// Update range slider values
function updateSliderValues() {
    // Width slider
    const widthSlider = document.getElementById('barcodeWidth');
    const widthValue = document.getElementById('widthValue');
    widthSlider.addEventListener('input', () => {
        widthValue.textContent = widthSlider.value;
    });
    
    // Height slider
    const heightSlider = document.getElementById('barcodeHeight');
    const heightValue = document.getElementById('heightValue');
    heightSlider.addEventListener('input', () => {
        heightValue.textContent = heightSlider.value;
    });
    
    // Text size slider
    const textSizeSlider = document.getElementById('textSize');
    const textSizeValue = document.getElementById('textSizeValue');
    textSizeSlider.addEventListener('input', () => {
        textSizeValue.textContent = textSizeSlider.value;
    });
}

// Update color text inputs when color picker changes
function updateColorInputs() {
    const barColor = document.getElementById('barColor');
    const barColorText = document.getElementById('barColorText');
    barColor.addEventListener('change', () => {
        barColorText.value = barColor.value;
    });
    
    const bgColor = document.getElementById('bgColor');
    const bgColorText = document.getElementById('bgColorText');
    bgColor.addEventListener('change', () => {
        bgColorText.value = bgColor.value;
    });
}

// Initialize the application
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            switchTab(btn.dataset.tab);
        });
    });
    
    // Generate button
    document.getElementById('generateBtn').addEventListener('click', generateBarcode);
    
    // Download and copy buttons
    document.getElementById('downloadBtn').addEventListener('click', downloadBarcode);
    document.getElementById('copyBtn').addEventListener('click', copyBarcodeToClipboard);
    
    // Format change event
    document.getElementById('barcodeFormat').addEventListener('change', updateFormatHelp);
    
    // Real-time validation
    document.getElementById('barcodeData').addEventListener('input', validateCurrentInput);
    
    // Enter key support
    document.getElementById('barcodeData').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            generateBarcode();
        }
    });
    
    document.getElementById('productName').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            generateBarcode();
        }
    });
    
    // Initialize slider values and color inputs
    updateSliderValues();
    updateColorInputs();
    
    // Initialize format help
    updateFormatHelp();
    
    // Dark mode detection
    if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        document.documentElement.classList.add('dark');
    }
    
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', event => {
        if (event.matches) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    });
    
    // Focus on barcode data input
    document.getElementById('barcodeData').focus();
});
