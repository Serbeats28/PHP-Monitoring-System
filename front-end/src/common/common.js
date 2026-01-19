
import ApiRequest from "./ApiConfig"

export async function getUserAccess(code){
    try {
        const res = await ApiRequest.get(`/menu/getuseraccess?code=${code}`)
        return res['data']
    } catch (err) {
        console.log(err)
    }
}

export function GridTableHelper (array){
    try {
        if(!Array.isArray(array) || array.length == 0){
            return {columnDefs: [], rowData: []}
        }

        const rowData = array.length == 0 ? [] : array 
        const colkeys = Object.keys(array[0])
        const totalCount = array[0].TotalCount 
        const columnDefs = colkeys.map((key) =>({
            headerName: key,
            field: key,
            hide: key  == 'Id' || key == 'TotalCount' ? true : false,
            sortable: false,
            filter: false,
            resizable: true,
            width: 250
        }))

        const gridOptions = {
            columnDefs,
            rowData,
            rowSelection: {
                mode: 'multiRow',        // Enables multi-row selection
                checkboxes: true,        // Enables checkboxes on each row
                headerCheckbox: false,    // Adds a "Select All" checkbox in header
            },
            defaultColDef: {
                resizable: true,
                sortable: true,
                filter: true
            },
            
        }
        return {columnDefs, rowData, totalCount, gridOptions}
    } 
    catch (err) {
        console.log(err)
    }
}

export async function  ModalHelper(formObj, isNew, isView, isEdit, data = {}){
    try {
        const form = {...formObj.MasterForm}
        const lookupDefaultValue = {}

        if(isNew) {
            for(const [datakey, value] of Object.entries(form)){
                if(form[datakey].attribute && form[datakey].url) {
                    form[datakey].field = 'select'
                    form[datakey].type = 'select'
                }
                else if(form[datakey].value || form[datakey].value !== '' ) form[datakey].value = ''
                
                
                form[datakey]._readonly = false
            }
            return {form, lookupDefaultValue}
        }

        if(isView){
            for(const [datakey, value] of Object.entries(form)){
                form[datakey].value = data[datakey]

                if(form[datakey].attribute && form[datakey].url){
                    const lookup = await lookUpChangingValue(form[datakey].url, form[datakey].attribute)
                    const lookupArray = Object.values(lookup)
                    const matched = lookupArray.find(l => l.Id == form[datakey].value)
                    if(matched) lookupDefaultValue[datakey] = matched.Text
                }
                
                form[datakey]._readonly = true
            }
        }
        if(isEdit){
            for(const [datakey, value] of Object.entries(form)){
                form[datakey].value = data[datakey]
                if(form[datakey].attribute && form[datakey].url){
                    const lookup = await lookUpChangingValue(form[datakey].url, form[datakey].attribute)
                    const lookupArray = Object.values(lookup)
                    const matched =  lookupArray.find(l => l.Id == form[datakey].value)
                    if(matched) lookupDefaultValue[datakey] = matched.Text
                }
                
                form[datakey]._readonly = false
                if(form[datakey].isEditable == false){
                    form[datakey]._readonly = true
                }
            }
        }
        
        return {form, lookupDefaultValue}
    } 
    catch (err) {
        console.log("common" + err)
    }
}

export function FormHelper(oldForm, newForm, id){
    try {
        const completePayloadObj = {Id: id, MasterForm: {}}
        for(const key in oldForm){
            completePayloadObj.MasterForm[key] = newForm[key]
        }

        return completePayloadObj
    } 
    catch (err) {
        console.log(err)
    }
}

export function FormValuesHelper(MasterFormField, result, isView, isEdit, isNew){
    try {
        const form = {}
        if(MasterFormField){
            // for v-model 
            for(const [key, datavalue] of Object.entries(result)){
                if(isNew){
                    form[key] = ''
                }
                else if(isEdit){
                    form[key] = datavalue.value
                }
                else if(isView){
                    form[key] = datavalue.value
                }
            }
            
            return form
        }
    } 
    catch (err) {
        console.log(err)
    }
}

export async function lookUpChangingValue(url, attribute){
    try {
        // console.log(lookUpChangingValue)
        const res = await ApiRequest.post(url, {attribute: attribute })
        const response = res['data']
        if(response['error_message'].length > 0) {
            alert(response['error_message'])
            isLoading.value = false
            return
        }
        return response['result']
    } 
    catch (err) {}
}

export async function processMenu(role){
    try {
        const res = await ApiRequest.get('/menu/getmenu')
        const response = res['data']

        if(response['error_message'].length > 0){
            errorMessageBox(response['error_message'])
            closeWaitBox()
            return
        }
        return response['menu']
    } 
    catch (err) {
        console.log(err)
    }
}
let currentProgress = 0;
let interval;
let timeCountIsOn = 0
let updateTimeout

const timeCount = function() {
    currentProgress += 1;

    interval = setTimeout(function() {
        timeCount();
    }, 20);

    if (currentProgress === 99) {
        clearTimeout(interval);
        timeCountIsOn = 0;
    }
}

export function showWaitBox (str) {
    // Check if the container already exists
    let container = document.getElementById("container-waitbox");
    if (!container) {
        // Create a container if it doesn't exist
        container = document.createElement("div");
        container.id = "container-waitbox";
        document.body.appendChild(container);
    }

    // Ensure the container is visible
    container.style.display = "block";

    // Check if the waitbox already exists
    let waitbox = document.getElementById("waitbox");
    if (waitbox) {
        const textLoading = document.getElementById("waitbox-text")
        textLoading.innerHTML = str
        return; // Exit after setting up the delayed update
    }

    // Create the waitbox
    waitbox = document.createElement("div");
    waitbox.id = "waitbox";
    waitbox.style.position = "fixed";
    waitbox.style.top = "0";
    waitbox.style.left = "0";
    waitbox.style.width = "100vw";
    waitbox.style.height = "100vh";
    waitbox.style.backgroundColor = "rgba(0, 0, 0, 0.6)";
    waitbox.style.display = "flex";
    waitbox.style.alignItems = "center";
    waitbox.style.justifyContent = "center";
    waitbox.style.zIndex = "9999";

    // Create the loading content container
    let loadingContent = document.createElement("div");
    loadingContent.id = "waitbox-content";
    loadingContent.style.textAlign = "center";
    loadingContent.style.padding = "20px";
    loadingContent.style.backgroundColor = "rgba(0, 0, 0, 0.8)";
    loadingContent.style.color = "white";
    loadingContent.style.borderRadius = "5px";

    // Add the Bootstrap spinner
    let spinner = document.createElement("div");
    spinner.className = "spinner-border text-light";
    spinner.setAttribute("role", "status");

    // Add screen-reader only text for accessibility
    let spinnerText = document.createElement("span");
    spinnerText.className = "sr-only";
    spinner.appendChild(spinnerText);

    // Add the loading message
    let textLoading = document.createElement("div");
    textLoading.id = "waitbox-text";
    textLoading.style.marginTop = "10px";
    textLoading.style.fontSize = "15px";
    textLoading.style.fontWeight = "bold";
    textLoading.innerHTML = str || "Loading...";

    // Append spinner and text to the content container
    loadingContent.appendChild(spinner);
    loadingContent.appendChild(textLoading);

    // Append the content container to the waitbox
    waitbox.appendChild(loadingContent);

    // Add the waitbox to the container
    container.appendChild(waitbox);

    // Start the time counter if not already running
    if (!timeCountIsOn) {
        timeCountIsOn = 1;
        timeCount();
    }
};


export function closeWaitBox () {
    const container = document.getElementById("container-waitbox");
    if (container) {
        clearTimeout(interval);
        clearTimeout(updateTimeout)
        currentProgress = 0;
        timeCountIsOn = 0;
        document.querySelector("#waitbox-text").innerHTML = ""
        container.style.display = "none"
    }
};


export function  errorMessageBox (error_message) {
    // Prevent multiple boxes
    if (document.getElementById('errorbox')) return;

    // Create overlay
    const errorbox = document.createElement('div');
    errorbox.id = 'errorbox';
    errorbox.style.position = 'fixed';
    errorbox.style.top = '0';
    errorbox.style.left = '0';
    errorbox.style.width = '100vw';
    errorbox.style.height = '100vh';
    errorbox.style.backgroundColor = 'rgba(0, 0, 0, 0.6)';
    errorbox.style.display = 'flex';
    errorbox.style.alignItems = 'center';
    errorbox.style.justifyContent = 'center';
    errorbox.style.zIndex = '9999';

    // Create message box container
    const messageContainer = document.createElement('div');
    messageContainer.style.minWidth = '260px';
    messageContainer.style.maxWidth = '400px';
    messageContainer.style.padding = '20px';
    messageContainer.style.backgroundColor = 'rgba(255, 255, 255, 0.95)';
    messageContainer.style.color = '#333';
    messageContainer.style.fontSize = '15px';
    messageContainer.style.fontWeight = 'bold';
    messageContainer.style.borderRadius = '8px';
    messageContainer.style.textAlign = 'center';
    messageContainer.style.position = 'relative';
    messageContainer.style.wordWrap = 'break-word';
    messageContainer.style.boxShadow = '0 4px 10px rgba(0,0,0,0.3)';
    messageContainer.style.maxHeight = '80vh';
    messageContainer.style.overflowY = 'auto'; // handle very long messages

    // Add red bar at the top
    const redBar = document.createElement('div');
    redBar.style.backgroundColor = 'red';
    redBar.style.height = '5px';
    redBar.style.width = '100%';
    redBar.style.position = 'absolute';
    redBar.style.top = '0';
    redBar.style.left = '0';
    redBar.style.borderTopLeftRadius = '8px';
    redBar.style.borderTopRightRadius = '8px';

    // Create error message text
    const messageText = document.createElement('div');
    messageText.innerText = error_message;
    messageText.style.margin = '20px 0';
    messageText.style.fontSize = '15px';
    messageText.style.lineHeight = '1.4';
    messageText.style.whiteSpace = 'pre-wrap'; // preserve newlines if any

    // Create OK button
    const okButton = document.createElement('button');
    okButton.innerText = 'OK';
    okButton.style.padding = '6px 20px';
    okButton.style.backgroundColor = '#007bff';
    okButton.style.color = 'white';
    okButton.style.border = 'none';
    okButton.style.borderRadius = '5px';
    okButton.style.cursor = 'pointer';
    okButton.style.marginTop = '10px';
    okButton.style.fontWeight = '600';

    // Close the box when OK clicked
    okButton.addEventListener('click', () => {
        document.body.removeChild(errorbox);
    });

    // Append parts
    messageContainer.appendChild(redBar);
    messageContainer.appendChild(messageText);
    messageContainer.appendChild(okButton);
    errorbox.appendChild(messageContainer);
    document.body.appendChild(errorbox);
}

export function confirmationBox(message, fYes, fNo){
    if (document.getElementById('confirmbox')) return;

    // Overlay
    const overlay = document.createElement('div');
    overlay.id = 'confirmbox';
    overlay.style.position = 'fixed';
    overlay.style.top = '0';
    overlay.style.left = '0';
    overlay.style.width = '100vw';
    overlay.style.height = '100vh';
    overlay.style.backgroundColor = 'rgba(0, 0, 0, 0.6)';
    overlay.style.display = 'flex';
    overlay.style.alignItems = 'center';
    overlay.style.justifyContent = 'center';
    overlay.style.zIndex = '9999';

    // Message container
    const box = document.createElement('div');
    box.style.width = '280px';
    box.style.padding = '20px';
    box.style.backgroundColor = 'rgba(255, 255, 255, 0.95)';
    box.style.color = '#333';
    box.style.fontSize = '15px';
    box.style.fontWeight = '500';
    box.style.borderRadius = '8px';
    box.style.textAlign = 'center';
    box.style.position = 'relative';
    box.style.boxShadow = '0 4px 10px rgba(0, 0, 0, 0.3)';

    // Red top bar
    const yellowBar = document.createElement('div');
    yellowBar.style.backgroundColor = '#cbdc35ff';
    yellowBar.style.height = '5px';
    yellowBar.style.width = '100%';
    yellowBar.style.position = 'absolute';
    yellowBar.style.top = '0';
    yellowBar.style.left = '0';
    yellowBar.style.borderTopLeftRadius = '8px';
    yellowBar.style.borderTopRightRadius = '8px';

    // Message text
    const text = document.createElement('div');
    text.innerText = message;
    text.style.margin = '15px 0 25px 0';
    text.style.fontSize = '15px';

    // Buttons container
    const buttonContainer = document.createElement('div');
    buttonContainer.style.display = 'flex';
    buttonContainer.style.justifyContent = 'center';
    buttonContainer.style.gap = '10px';

    // OK button
    const okButton = document.createElement('button');
    okButton.innerText = 'Confirm';
    okButton.style.padding = '6px 20px';
    okButton.style.backgroundColor = '#007bff';
    okButton.style.color = 'white';
    okButton.style.border = 'none';
    okButton.style.borderRadius = '5px';
    okButton.style.cursor = 'pointer';
    okButton.onclick = () =>{
        document.body.removeChild(overlay);
        if(typeof fYes == 'function') fYes()
    }
    // Cancel button
    const cancelButton = document.createElement('button');
    cancelButton.innerText = 'Cancel';
    cancelButton.style.padding = '6px 20px';
    cancelButton.style.backgroundColor = '#8d969eff';
    cancelButton.style.color = 'white';
    cancelButton.style.border = 'none';
    cancelButton.style.borderRadius = '5px'
    cancelButton.style.cursor = 'pointer'

    cancelButton.onclick = () =>{
        document.body.removeChild(overlay);
    }

    // Assemble
    buttonContainer.appendChild(cancelButton);
    buttonContainer.appendChild(okButton);
    box.appendChild(yellowBar);
    box.appendChild(text);
    box.appendChild(buttonContainer);
    overlay.appendChild(box);
    document.body.appendChild(overlay);
}