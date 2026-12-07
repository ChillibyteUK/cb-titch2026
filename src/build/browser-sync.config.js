module.exports = {
	proxy: 'titch.local/',
	host: 'titch.local',
	open: 'external',
	notify: false,
	files: ['./css/*.min.css', './js/*.min.js', './**/*.php'],
};
