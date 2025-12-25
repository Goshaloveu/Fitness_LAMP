<style>
    /* Стили формы создания тренировки (переиспользуются из lab8) */
    .form-container {
        background: white;
        padding: 35px;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .form-row {
        margin-bottom: 25px;
    }
    .form-row label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #0277BD;
        font-size: 1em;
    }
    .form-row input[type="text"],
    .form-row input[type="number"],
    .form-row input[type="tel"],
    .form-row input[type="date"],
    .form-row input[type="color"],
    .form-row select,
    .form-row textarea {
        width: 100%;
        padding: 12px;
        font-size: 1em;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        transition: all 0.3s;
        font-family: 'Roboto', sans-serif;
    }
    .form-row input:focus,
    .form-row select:focus,
    .form-row textarea:focus {
        outline: none;
        border-color: #29B6F6;
        box-shadow: 0 0 0 3px rgba(41, 182, 246, 0.1);
    }
    .form-row textarea {
        min-height: 100px;
        resize: vertical;
    }
    .radio-group,
    .checkbox-group {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .radio-item,
    .checkbox-item {
        display: flex;
        align-items: center;
        padding: 10px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .radio-item:hover,
    .checkbox-item:hover {
        border-color: #29B6F6;
        background: #E3F2FD;
    }
    .radio-item input[type="radio"],
    .checkbox-item input[type="checkbox"] {
        width: 20px;
        height: 20px;
        margin-right: 10px;
        cursor: pointer;
    }
    .radio-item label,
    .checkbox-item label {
        cursor: pointer;
        margin: 0;
        font-weight: 400;
        color: #333;
    }
    .range-container {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .range-container input[type="range"] {
        flex: 1;
        height: 8px;
        border-radius: 5px;
        background: #e0e0e0;
        outline: none;
    }
    .range-container input[type="range"]::-webkit-slider-thumb {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #0277BD;
        cursor: pointer;
        -webkit-appearance: none;
        appearance: none;
    }
    .range-container input[type="range"]::-moz-range-thumb {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #0277BD;
        cursor: pointer;
    }
    .range-value {
        min-width: 40px;
        text-align: center;
        font-size: 1.2em;
        font-weight: 600;
        color: #0277BD;
        padding: 5px 10px;
        background: #E3F2FD;
        border-radius: 8px;
    }
    .color-picker-container {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .color-picker-container input[type="color"] {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        cursor: pointer;
    }
    .color-preview {
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        color: white;
        background: #0277BD;
    }
    .submit-btn {
        background: #0277BD;
        color: white;
        padding: 15px 30px;
        font-size: 1.1em;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
        font-weight: 500;
        display: block;
        width: 100%;
        margin-top: 20px;
    }
    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(2, 119, 189, 0.4);
    }
    .info-text {
        font-size: 0.9em;
        color: #666;
        margin-top: 5px;
    }
    .required {
        color: #F44336;
        font-weight: bold;
    }
    .form-section {
        background: #F5F5F5;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        border-left: 4px solid #29B6F6;
    }
    .form-section h3 {
        color: #0277BD;
        margin-bottom: 15px;
        font-size: 1.2em;
    }
</style>

