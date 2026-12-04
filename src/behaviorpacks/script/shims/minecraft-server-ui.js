// Minimal @minecraft/server-ui shim: forms exist but cannot be shown yet.
function unsupportedForm(kind){
    return class {
        constructor(){}
        title(){ return this; }
        body(){ return this; }
        button(){ return this; }
        label(){ return this; }
        textField(){ return this; }
        dropdown(){ return this; }
        slider(){ return this; }
        toggle(){ return this; }
        divider(){ return this; }
        header(){ return this; }
        submitButton(){ return this; }
        show(){ return Promise.reject(new Error(kind + " cannot be shown: TodiumX's Script API does not implement forms yet")); }
    };
}
export const ActionFormData = unsupportedForm("ActionFormData");
export const MessageFormData = unsupportedForm("MessageFormData");
export const ModalFormData = unsupportedForm("ModalFormData");
