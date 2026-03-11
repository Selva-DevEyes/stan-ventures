const counters = document.querySelectorAll(".counter");

counters.forEach(counter => {

    const target = +counter.dataset.target;

    let count = 0;

    const updateCounter = () => {

        const increment = target / 200;

        if(count < target){
            count += increment;
            counter.innerText = formatNumber(count);
            requestAnimationFrame(updateCounter);
        } else {
            counter.innerText = formatNumber(target);
        }

    };

    updateCounter();

});

function formatNumber(num){

    if(num >= 1000000){
        return (num/1000000).toFixed(1) + "M";
    }

    if(num >= 1000){
        return Math.floor(num/1000) + "K+";
    }

    return Math.floor(num) + "%";

}

