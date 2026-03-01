import { useEffect, useRef, useState } from 'react'

interface UsePollingOptions<T> {
    fetchFn: () => Promise<T>
    interval?: number // ms
    shouldStop?: (data: T) => boolean
    onUpdate?: (data: T) => void
    enabled?: boolean
}

export function usePolling<T>({
    fetchFn,
    interval = 2000,
    shouldStop,
    onUpdate,
    enabled = true
}: UsePollingOptions<T>) {
    const [data, setData] = useState<T | null>(null)
    const [loading, setLoading] = useState(true)
    const [error, setError] = useState<string | null>(null)
    const intervalRef = useRef<NodeJS.Timeout | null>(null)

    useEffect(() => {
        if (!enabled) {
            return
        }

        async function poll() {
            try {
                const result = await fetchFn()
                setData(result)
                setLoading(false)
                setError(null)

                if (onUpdate) {
                    onUpdate(result)
                }

                // Verificar se deve parar
                if (shouldStop && shouldStop(result)) {
                    if (intervalRef.current) {
                        clearInterval(intervalRef.current)
                        intervalRef.current = null
                    }
                }
            } catch (err: any) {
                setError(err.message)
                setLoading(false)
            }
        }

        // Poll imediato
        poll()

        // Polling periódico
        intervalRef.current = setInterval(poll, interval)

        // Cleanup
        return () => {
            if (intervalRef.current) {
                clearInterval(intervalRef.current)
            }
        }
    }, [enabled, interval])

    return { data, loading, error }
}
