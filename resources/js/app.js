import './bootstrap';

qz.websocket.connect()
.then(() => qz.printers.find())
.then(printers => {

    console.log(printers);

    alert(JSON.stringify(printers));

});