/**
 * JavaScript para el formulario de recetas con pasos paginados
 */

console.log('🚀 ARCHIVO JAVASCRIPT CARGADO - VERSION CON DATOS EXISTENTES');

class RecetaFormWizard {
    constructor() {
        this.currentStep = 1;
        this.totalSteps = 4;
        this.ingredientCount = 0;
        this.stepCount = 0;
        this.autocompleteTimeout = null;
        this.currentSuggestions = [];
        this.selectedSuggestionIndex = -1;

        this.init();
    }

    init() {
        console.log('=== INICIALIZANDO RECETA FORM WIZARD ===');
        console.log('window.recetaForm disponible:', !!window.recetaForm);
        if (window.recetaForm) {
            console.log('Datos de window.recetaForm:', window.recetaForm);
        }
        
        this.setupEventListeners();
        this.setupImageUpload();
        
        // Cargar datos existentes o agregar campos vacíos
        if (window.recetaForm && window.recetaForm.isUpdate) {
            console.log('Modo edición detectado, cargando datos existentes...');
            this.loadExistingData();
        } else {
            console.log('Modo creación detectado, agregando campos vacíos...');
            this.addInitialIngredient();
            this.addInitialStep();
        }
        
        // Asegurar que el primer paso esté visible
        this.initializeFirstStep();
        
        this.updateNavigationButtons();
        this.updateProgressIndicator();
        
        console.log('=== INICIALIZACIÓN COMPLETADA ===');
    }

    initializeFirstStep() {
        // Ocultar todos los pasos
        for (let i = 1; i <= this.totalSteps; i++) {
            const stepElement = document.getElementById(`step-${i}`);
            if (stepElement) {
                stepElement.classList.remove('active');
            }
        }
        
        // Mostrar el primer paso
        const firstStep = document.getElementById('step-1');
        if (firstStep) {
            firstStep.classList.add('active');
        }
        
        console.log('Inicializando formulario - Paso 1 activo');
    }

    setupEventListeners() {
        // Navegación entre pasos
        document.getElementById('next-step').addEventListener('click', () => {
            this.nextStep();
        });

        document.getElementById('prev-step').addEventListener('click', () => {
            this.prevStep();
        });

        // Envío del formulario
        document.getElementById('submit-recipe').addEventListener('click', (e) => {
            this.submitForm(e);
        });

        // Botón agregar ingrediente
        document.getElementById('add-ingredient').addEventListener('click', () => {
            this.addIngredient();
        });

        // Botón agregar paso de instrucciones
        document.getElementById('add-step').addEventListener('click', () => {
            this.addInstructionStep();
        });

        // Event delegation para elementos dinámicos
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-ingredient') || e.target.closest('.remove-ingredient')) {
                this.removeIngredient(e.target.closest('.remove-ingredient'));
            }
            if (e.target.classList.contains('remove-step') || e.target.closest('.remove-step')) {
                this.removeInstructionStep(e.target.closest('.remove-step'));
            }
            if (e.target.id === 'remove-image') {
                this.removeImage();
            }
        });

        // Event delegation para autocomplete
        document.addEventListener('input', (e) => {
            if (e.target.classList.contains('ingredient-input')) {
                this.handleIngredientInput(e.target);
            }
        });

        // Manejar teclas en el autocomplete
        document.addEventListener('keydown', (e) => {
            if (e.target.classList.contains('ingredient-input')) {
                this.handleKeyNavigation(e);
            }
        });

        // Cerrar autocomplete al hacer click fuera
        document.addEventListener('click', (e) => {
            if (!e.target.classList.contains('ingredient-input') && 
                !e.target.classList.contains('autocomplete-suggestion')) {
                this.hideAllAutocomplete();
            }
        });

        // Navegación con teclado
        document.addEventListener('keydown', (e) => {
            if (e.ctrlKey || e.metaKey) {
                if (e.key === 'ArrowRight' && this.currentStep < this.totalSteps) {
                    e.preventDefault();
                    this.nextStep();
                } else if (e.key === 'ArrowLeft' && this.currentStep > 1) {
                    e.preventDefault();
                    this.prevStep();
                }
            }
        });
    }

    // Navegación entre pasos
    nextStep() {
        if (this.validateCurrentStep()) {
            if (this.currentStep < this.totalSteps) {
                this.goToStep(this.currentStep + 1);
            }
        }
    }

    prevStep() {
        if (this.currentStep > 1) {
            this.goToStep(this.currentStep - 1);
        }
    }

    goToStep(step) {
        // Ocultar todos los pasos
        for (let i = 1; i <= this.totalSteps; i++) {
            const stepElement = document.getElementById(`step-${i}`);
            if (stepElement) {
                stepElement.classList.remove('active');
            }
        }

        // Mostrar nuevo paso
        this.currentStep = step;
        const newStepElement = document.getElementById(`step-${this.currentStep}`);
        if (newStepElement) {
            newStepElement.classList.add('active');
        }

        // Actualizar indicadores
        this.updateProgressIndicator();
        this.updateNavigationButtons();

        // Scroll suave hacia arriba
        window.scrollTo({ top: 0, behavior: 'smooth' });

        // Debug: verificar que el paso se está mostrando
        console.log(`Cambiando al paso ${step}`);
        console.log('Elemento del paso:', newStepElement);
        console.log('Tiene clase active:', newStepElement ? newStepElement.classList.contains('active') : 'No encontrado');
    }

    updateProgressIndicator() {
        const steps = document.querySelectorAll('.progress-step');
        const lines = document.querySelectorAll('.progress-line');

        steps.forEach((step, index) => {
            const stepNumber = index + 1;
            step.classList.remove('active', 'completed');
            
            if (stepNumber < this.currentStep) {
                step.classList.add('completed');
            } else if (stepNumber === this.currentStep) {
                step.classList.add('active');
            }
        });

        lines.forEach((line, index) => {
            const lineNumber = index + 1;
            line.classList.remove('active', 'completed');
            
            if (lineNumber < this.currentStep) {
                line.classList.add('completed');
            } else if (lineNumber === this.currentStep) {
                line.classList.add('active');
            }
        });
    }

    updateNavigationButtons() {
        const prevBtn = document.getElementById('prev-step');
        const nextBtn = document.getElementById('next-step');
        const submitBtn = document.getElementById('submit-recipe');

        // Botón anterior
        prevBtn.style.display = this.currentStep > 1 ? 'block' : 'none';

        // Botón siguiente / enviar
        if (this.currentStep === this.totalSteps) {
            nextBtn.style.display = 'none';
            submitBtn.style.display = 'block';
        } else {
            nextBtn.style.display = 'block';
            submitBtn.style.display = 'none';
        }
    }

    // Validación por pasos
    validateCurrentStep() {
        switch (this.currentStep) {
            case 1:
                return this.validateStep1();
            case 2:
                return this.validateStep2();
            case 3:
                return this.validateStep3();
            case 4:
                return this.validateStep4();
            default:
                return true;
        }
    }

    validateStep1() {
        // Paso 1 (imagen) es opcional
        return true;
    }

    validateStep2() {
        let isValid = true;
        const errors = [];

        // Validar título
        const titulo = document.querySelector('input[name="Receta[titulo]"]');
        if (!titulo.value.trim()) {
            errors.push('El título es obligatorio');
            titulo.classList.add('is-invalid');
            isValid = false;
        } else {
            titulo.classList.remove('is-invalid');
            titulo.classList.add('is-valid');
        }

        // Validar categoría
        const categoria = document.querySelector('select[name="Receta[categoria_id]"]');
        if (!categoria.value) {
            errors.push('Debes seleccionar una categoría');
            categoria.classList.add('is-invalid');
            isValid = false;
        } else {
            categoria.classList.remove('is-invalid');
            categoria.classList.add('is-valid');
        }

        if (!isValid) {
            this.showErrorAlert(errors);
        }

        return isValid;
    }

    validateStep3() {
        const ingredientes = document.querySelectorAll('input[name="ingredientes_nombres[]"]');
        const hasIngredients = Array.from(ingredientes).some(input => input.value.trim());
        
        if (!hasIngredients) {
            this.showErrorAlert(['Debes agregar al menos un ingrediente']);
            return false;
        }

        return true;
    }

    validateStep4() {
        const pasos = document.querySelectorAll('textarea[name="pasos_descripciones[]"]');
        const hasSteps = Array.from(pasos).some(textarea => textarea.value.trim());
        
        if (!hasSteps) {
            this.showErrorAlert(['Debes agregar al menos un paso de preparación']);
            return false;
        }

        return true;
    }

    showErrorAlert(errors) {
        const errorMessage = 'Por favor corrige los siguientes errores:\n' + errors.join('\n');
        alert(errorMessage);
    }

    // Gestión de imagen
    setupImageUpload() {
        const fileInput = document.getElementById('imagen-file-input');
        const placeholder = document.getElementById('default-placeholder');
        const previewContainer = document.getElementById('image-preview-container');
        const previewImage = document.getElementById('image-preview');

        // Hacer clic en el placeholder para abrir el selector de archivos
        placeholder.addEventListener('click', () => {
            fileInput.click();
        });

        // Manejar cambio de archivo
        fileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            
            if (file) {
                if (this.validateImageFile(file)) {
                    this.showImagePreview(file, previewImage, placeholder, previewContainer);
                } else {
                    fileInput.value = '';
                }
            }
        });

        // Drag and drop functionality
        placeholder.addEventListener('dragover', (e) => {
            e.preventDefault();
            placeholder.classList.add('dragover');
        });

        placeholder.addEventListener('dragleave', (e) => {
            e.preventDefault();
            placeholder.classList.remove('dragover');
        });

        placeholder.addEventListener('drop', (e) => {
            e.preventDefault();
            placeholder.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                const file = files[0];
                if (this.validateImageFile(file)) {
                    fileInput.files = files;
                    this.showImagePreview(file, previewImage, placeholder, previewContainer);
                }
            }
        });
    }

    validateImageFile(file) {
        // Validar tipo de archivo
        if (!file.type.startsWith('image/')) {
            alert('Por favor selecciona un archivo de imagen válido.');
            return false;
        }

        // Validar tamaño (5MB)
        if (file.size > 5 * 1024 * 1024) {
            alert('La imagen es demasiado grande. El tamaño máximo es 5MB.');
            return false;
        }

        return true;
    }

    showImagePreview(file, previewImage, placeholder, previewContainer) {
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImage.src = e.target.result;
            placeholder.style.display = 'none';
            previewContainer.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }

    removeImage() {
        const fileInput = document.getElementById('imagen-file-input');
        const placeholder = document.getElementById('default-placeholder');
        const previewContainer = document.getElementById('image-preview-container');
        
        fileInput.value = '';
        placeholder.style.display = 'flex';
        previewContainer.style.display = 'none';
    }

    // Gestión de ingredientes
    addInitialIngredient() {
        this.addIngredient();
    }

    addIngredient() {
        const template = document.getElementById('ingredient-template').innerHTML;
        const container = document.getElementById('ingredients-container');
        
        const wrapper = document.createElement('div');
        wrapper.innerHTML = template;
        
        const ingredientItem = wrapper.firstElementChild;
        container.appendChild(ingredientItem);

        this.ingredientCount++;
        this.updateRemoveButtons('ingredient');

        // Focus en el nuevo campo
        setTimeout(() => {
            const newInput = ingredientItem.querySelector('.ingredient-input');
            if (newInput) newInput.focus();
        }, 100);
    }

    removeIngredient(button) {
        const ingredientItem = button.closest('.ingredient-badge-item');
        
        // Animación de salida
        ingredientItem.style.transition = 'all 0.3s ease';
        ingredientItem.style.opacity = '0';
        ingredientItem.style.transform = 'translateX(-100%)';
        
        setTimeout(() => {
            ingredientItem.remove();
            this.ingredientCount--;
            this.updateRemoveButtons('ingredient');
        }, 300);
    }

    // Gestión de pasos de instrucciones
    addInitialStep() {
        this.addInstructionStep();
    }

    addInstructionStep() {
        const template = document.getElementById('step-template').innerHTML;
        const container = document.getElementById('steps-container');
        
        const wrapper = document.createElement('div');
        wrapper.innerHTML = template;
        
        const stepItem = wrapper.firstElementChild;
        container.appendChild(stepItem);

        this.stepCount++;
        this.updateStepNumbers();
        this.updateRemoveButtons('step');

        // Focus en el nuevo campo
        setTimeout(() => {
            const newTextarea = stepItem.querySelector('.step-textarea');
            if (newTextarea) newTextarea.focus();
        }, 100);
    }

    removeInstructionStep(button) {
        const stepItem = button.closest('.step-item');
        
        // Animación de salida
        stepItem.style.transition = 'all 0.3s ease';
        stepItem.style.opacity = '0';
        stepItem.style.transform = 'translateX(-100%)';
        
        setTimeout(() => {
            stepItem.remove();
            this.stepCount--;
            this.updateStepNumbers();
            this.updateRemoveButtons('step');
        }, 300);
    }

    updateRemoveButtons(type) {
        const items = type === 'ingredient' 
            ? document.querySelectorAll('.ingredient-badge-item')
            : document.querySelectorAll('.step-item');
            
        items.forEach(item => {
            const removeBtn = item.querySelector(`.remove-${type}`);
            if (removeBtn) {
                removeBtn.style.display = items.length > 1 ? 'inline-block' : 'none';
            }
        });
    }

    updateStepNumbers() {
        const stepItems = document.querySelectorAll('.step-item');
        stepItems.forEach((item, index) => {
            const numberBadge = item.querySelector('.step-number');
            if (numberBadge) {
                numberBadge.textContent = index + 1;
            }
        });
    }

    // Autocompletado de ingredientes
    handleIngredientInput(input) {
        const query = input.value.trim();
        
        clearTimeout(this.autocompleteTimeout);
        
        if (query.length < 2) {
            this.hideAutocomplete(input);
            return;
        }

        this.autocompleteTimeout = setTimeout(() => {
            this.fetchIngredientSuggestions(input, query);
        }, 300);
    }

    async fetchIngredientSuggestions(input, query) {
        try {
            const response = await fetch(
                `${window.recetaForm.autoCompleteUrl}?q=${encodeURIComponent(query)}`,
                {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            if (response.ok) {
                const suggestions = await response.json();
                this.showAutocomplete(input, suggestions);
            }
        } catch (error) {
            console.error('Error fetching ingredient suggestions:', error);
        }
    }

    showAutocomplete(input, suggestions) {
        const suggestionsContainer = input.parentElement.querySelector('.autocomplete-suggestions');
        
        if (suggestions.length === 0) {
            this.hideAutocomplete(input);
            return;
        }

        this.currentSuggestions = suggestions;
        this.selectedSuggestionIndex = -1;
        
        suggestionsContainer.innerHTML = '';
        
        suggestions.forEach((suggestion, index) => {
            const item = document.createElement('div');
            item.className = 'autocomplete-suggestion';
            item.textContent = suggestion.nombre;
            item.addEventListener('click', () => {
                this.selectSuggestion(input, suggestion.nombre);
            });
            suggestionsContainer.appendChild(item);
        });
        
        suggestionsContainer.style.display = 'block';
    }

    hideAutocomplete(input) {
        const suggestionsContainer = input.parentElement.querySelector('.autocomplete-suggestions');
        if (suggestionsContainer) {
            suggestionsContainer.style.display = 'none';
        }
        this.currentSuggestions = [];
        this.selectedSuggestionIndex = -1;
    }

    hideAllAutocomplete() {
        document.querySelectorAll('.autocomplete-suggestions').forEach(container => {
            container.style.display = 'none';
        });
        this.currentSuggestions = [];
        this.selectedSuggestionIndex = -1;
    }

    selectSuggestion(input, value) {
        input.value = value;
        this.hideAutocomplete(input);
        
        // Enfocar el siguiente campo (cantidad)
        const quantityInput = input.closest('.ingredient-badge-item').querySelector('input[name="ingredientes_cantidades[]"]');
        if (quantityInput) {
            quantityInput.focus();
        }
    }

    handleKeyNavigation(e) {
        const input = e.target;
        const suggestionsContainer = input.parentElement.querySelector('.autocomplete-suggestions');
        
        if (!suggestionsContainer || suggestionsContainer.style.display === 'none' || this.currentSuggestions.length === 0) {
            return;
        }

        switch (e.key) {
            case 'ArrowDown':
                e.preventDefault();
                this.selectedSuggestionIndex = Math.min(
                    this.selectedSuggestionIndex + 1,
                    this.currentSuggestions.length - 1
                );
                this.updateSelectedSuggestion(suggestionsContainer);
                break;
                
            case 'ArrowUp':
                e.preventDefault();
                this.selectedSuggestionIndex = Math.max(this.selectedSuggestionIndex - 1, -1);
                this.updateSelectedSuggestion(suggestionsContainer);
                break;
                
            case 'Enter':
                e.preventDefault();
                if (this.selectedSuggestionIndex >= 0) {
                    const selectedSuggestion = this.currentSuggestions[this.selectedSuggestionIndex];
                    this.selectSuggestion(input, selectedSuggestion.nombre);
                }
                break;
                
            case 'Escape':
                this.hideAutocomplete(input);
                break;
        }
    }

    updateSelectedSuggestion(container) {
        const suggestions = container.querySelectorAll('.autocomplete-suggestion');
        
        suggestions.forEach((suggestion, index) => {
            suggestion.classList.toggle('selected', index === this.selectedSuggestionIndex);
        });

        // Scroll hacia el elemento seleccionado
        if (this.selectedSuggestionIndex >= 0) {
            const selectedElement = suggestions[this.selectedSuggestionIndex];
            selectedElement.scrollIntoView({ block: 'nearest' });
        }
    }

    // Cargar datos existentes en modo edición
    loadExistingData() {
        console.log('=== CARGANDO DATOS EXISTENTES ===');
        console.log('isUpdate:', window.recetaForm.isUpdate);
        console.log('existingIngredients:', window.recetaForm.existingIngredients);
        console.log('existingSteps:', window.recetaForm.existingSteps);
        console.log('existingImage:', window.recetaForm.existingImage);
        
        // Cargar imagen existente
        if (window.recetaForm.existingImage) {
            console.log('Cargando imagen existente:', window.recetaForm.existingImage);
            this.loadExistingImage(window.recetaForm.existingImage);
        }
        
        // Cargar ingredientes existentes
        if (window.recetaForm.existingIngredients && window.recetaForm.existingIngredients.length > 0) {
            console.log('Cargando', window.recetaForm.existingIngredients.length, 'ingredientes existentes');
            window.recetaForm.existingIngredients.forEach((ingredient, index) => {
                console.log(`Ingrediente ${index + 1}:`, ingredient);
                this.addIngredientWithData(ingredient.nombre, ingredient.cantidad);
            });
        } else {
            console.log('No hay ingredientes existentes, agregando uno vacío');
            // Si no hay ingredientes, agregar uno vacío
            this.addInitialIngredient();
        }
        
        // Cargar pasos existentes
        if (window.recetaForm.existingSteps && window.recetaForm.existingSteps.length > 0) {
            console.log('Cargando', window.recetaForm.existingSteps.length, 'pasos existentes');
            window.recetaForm.existingSteps.forEach((step, index) => {
                console.log(`Paso ${index + 1}:`, step);
                this.addStepWithData(step.descripcion);
            });
        } else {
            console.log('No hay pasos existentes, agregando uno vacío');
            // Si no hay pasos, agregar uno vacío
            this.addInitialStep();
        }
        
        console.log('=== FIN CARGA DE DATOS EXISTENTES ===');
    }
    
    loadExistingImage(imagePath) {
        const placeholder = document.getElementById('default-placeholder');
        const previewContainer = document.getElementById('image-preview-container');
        const previewImage = document.getElementById('image-preview');
        
        if (imagePath && placeholder && previewContainer && previewImage) {
            previewImage.src = imagePath;
            placeholder.style.display = 'none';
            previewContainer.style.display = 'block';
        }
    }
    
    addIngredientWithData(nombre, cantidad) {
        console.log('Agregando ingrediente con datos:', {nombre, cantidad});
        
        const template = document.getElementById('ingredient-template').innerHTML;
        const container = document.getElementById('ingredients-container');
        
        if (!template) {
            console.error('No se encontró el template de ingrediente');
            return;
        }
        
        if (!container) {
            console.error('No se encontró el contenedor de ingredientes');
            return;
        }
        
        const wrapper = document.createElement('div');
        wrapper.innerHTML = template;
        
        const ingredientItem = wrapper.firstElementChild;
        
        // Llenar con datos existentes
        const nombreInput = ingredientItem.querySelector('input[name="ingredientes_nombres[]"]');
        const cantidadInput = ingredientItem.querySelector('input[name="ingredientes_cantidades[]"]');
        
        if (nombreInput) {
            nombreInput.value = nombre || '';
            console.log('Valor asignado a nombre:', nombreInput.value);
        } else {
            console.error('No se encontró el input de nombre');
        }
        
        if (cantidadInput) {
            cantidadInput.value = cantidad || '';
            console.log('Valor asignado a cantidad:', cantidadInput.value);
        } else {
            console.error('No se encontró el input de cantidad');
        }
        
        container.appendChild(ingredientItem);
        this.ingredientCount++;
        this.updateRemoveButtons('ingredient');
        
        console.log('Ingrediente agregado exitosamente. Total ingredientes:', this.ingredientCount);
    }
    
    addStepWithData(descripcion) {
        console.log('Agregando paso con datos:', {descripcion});
        
        const template = document.getElementById('step-template').innerHTML;
        const container = document.getElementById('steps-container');
        
        if (!template) {
            console.error('No se encontró el template de paso');
            return;
        }
        
        if (!container) {
            console.error('No se encontró el contenedor de pasos');
            return;
        }
        
        const wrapper = document.createElement('div');
        wrapper.innerHTML = template;
        
        const stepItem = wrapper.firstElementChild;
        
        // Llenar con datos existentes
        const textareaInput = stepItem.querySelector('textarea[name="pasos_descripciones[]"]');
        if (textareaInput) {
            textareaInput.value = descripcion || '';
            console.log('Valor asignado a descripción:', textareaInput.value);
        } else {
            console.error('No se encontró el textarea de descripción');
        }
        
        container.appendChild(stepItem);
        this.stepCount++;
        this.updateStepNumbers();
        this.updateRemoveButtons('step');
        
        console.log('Paso agregado exitosamente. Total pasos:', this.stepCount);
    }

    // Envío del formulario
    submitForm(e) {
        if (this.validateCurrentStep()) {
            // Validación final de todo el formulario
            if (this.validateCompleteForm()) {
                // El formulario se enviará normalmente
                return true;
            } else {
                e.preventDefault();
                return false;
            }
        } else {
            e.preventDefault();
            return false;
        }
    }

    validateCompleteForm() {
        // Validación completa antes del envío
        const errors = [];

        // Título
        const titulo = document.querySelector('input[name="Receta[titulo]"]');
        if (!titulo.value.trim()) {
            errors.push('El título es obligatorio');
        }

        // Categoría
        const categoria = document.querySelector('select[name="Receta[categoria_id]"]');
        if (!categoria.value) {
            errors.push('Debes seleccionar una categoría');
        }

        // Ingredientes
        const ingredientes = document.querySelectorAll('input[name="ingredientes_nombres[]"]');
        const hasIngredients = Array.from(ingredientes).some(input => input.value.trim());
        if (!hasIngredients) {
            errors.push('Debes agregar al menos un ingrediente');
        }

        // Pasos
        const pasos = document.querySelectorAll('textarea[name="pasos_descripciones[]"]');
        const hasSteps = Array.from(pasos).some(textarea => textarea.value.trim());
        if (!hasSteps) {
            errors.push('Debes agregar al menos un paso de preparación');
        }

        if (errors.length > 0) {
            this.showErrorAlert(errors);
            return false;
        }

        return true;
    }
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    console.log('=== DOM CONTENT LOADED ===');
    console.log('window.recetaForm al inicializar:', window.recetaForm);
    new RecetaFormWizard();
});