import axios from 'axios';

export const http = axios.create({
    headers: {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    },
});

export function requestFailure(error: unknown): {
    message: string;
    fields: Record<string, string[]>;
} {
    if (axios.isAxiosError<{ errors?: Record<string, string[]> }>(error)) {
        switch (error.response?.status) {
            case 422:
                return {
                    message: 'Check the fields and try again.',
                    fields: error.response.data.errors ?? {},
                };
            case 401:
                return { message: 'Your session ended. Sign in and try again.', fields: {} };
            case 403:
                return { message: 'Only the portfolio owner can do this.', fields: {} };
            case 419:
                return { message: 'Refresh the page, then try again.', fields: {} };
            case 404:
                return { message: 'This project no longer exists. Refresh the list.', fields: {} };
        }
    }
    return { message: 'The request failed. Check the connection and try again.', fields: {} };
}
