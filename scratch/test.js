const svgToLottie = require('svg-to-lottie');
const fs = require('fs');

async function convert() {
    try {
        const svgString = fs.readFileSync('../wp-content/plugins/namazj-elementor-widgets/assets/images/Primary Vertical.svg', 'utf8');
        const lottieJson = svgToLottie(svgString); // or whatever the API is
        fs.writeFileSync('logo.json', JSON.stringify(lottieJson));
        console.log("Success");
    } catch (e) {
        console.error(e);
    }
}
convert();
