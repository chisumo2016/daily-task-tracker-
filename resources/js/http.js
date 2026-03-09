import axios from "axios";

const http = axios.create({
    headers: {
        'X-Requested-With' : 'XMLHttpRequest'
    }
})

http.interceptors.request.use(
    response => response,
    error => {
        if (! error.response) {
            alert('Unable to connect to the server')

            return Promise.reject(error);
        }

        const status = error.response.status;

        switch (status) {
            case 401:
                window.location.href = '/login';
                break

            case 419:
                window.location.reload()
                break
            case 500:
                alert('A server error occurred');
        }

        return Promise.reject(error);
    }
)

export default http;
