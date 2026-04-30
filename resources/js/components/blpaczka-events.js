export default class BlpaczkaEvents {
    static create (eventName, eventData) {
        const blpaczkaEvent = new CustomEvent(eventName, {
            detail: eventData
        });
        document.body.dispatchEvent(blpaczkaEvent);
    }

    static listen(eventName, callback) {
        document.body.addEventListener(eventName, event => {
            callback(event);
        });
    }
}