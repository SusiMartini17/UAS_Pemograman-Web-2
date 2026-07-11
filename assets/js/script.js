function updateClock() {

    const clock = document.getElementById("clock");

    if (!clock) return;

    const now = new Date();

    const options = {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    };

    clock.innerHTML = now.toLocaleTimeString('id-ID', options);

}

setInterval(updateClock, 1000);

updateClock();