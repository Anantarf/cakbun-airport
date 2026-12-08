export default function weatherWidget() {
    return {
        temp: '...',
        desc: 'Memuat cuaca...',
        icon: 'cloud',
        isEstimate: false,
        async fetchWeather() {
            try {
                const res = await fetch('/weather', { headers: { Accept: 'application/json' } });
                if (!res.ok) throw new Error('Weather endpoint failed');
                const data = await res.json();
                this.temp = `${data.temp}°C`;
                this.desc = data.desc || 'Berawan';
                this.icon = data.icon || 'cloud';
                this.isEstimate = Boolean(data.is_estimate);
            } catch (e) {
                this.temp = '28°C';
                this.desc = 'Cerah (perkiraan)';
                this.icon = 'sun';
                this.isEstimate = true;
            }
        },
    };
}
