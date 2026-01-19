import axios from "axios";


const ApiRequest = axios.create({
    baseURL: '/api'
})
ApiRequest.interceptors.request.use(config => {
    config.headers['x-api-key'] = 'b6115299004a6f1746d79fd838e10'

    const sessionId = localStorage.getItem('UserId') || null
    if(sessionId) config.headers['x-session-id'] = sessionId
    return config
})

export default ApiRequest