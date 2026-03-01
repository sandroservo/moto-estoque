import { useState, useEffect } from 'react'

interface UsePollingProps<T> {
    fetchFn: () => Promise<T>
    interval: number
    shouldStop?: (data: T) => boolean
    onUpdate?: (data: T) => void
    enabled?: boolean
}

export function usePolling<T>({ fetchFn, interval, shouldStop, onUpdate, enabled = true }: UsePollingProps<T>) {
    const [data, setData] = useState<T | null>(null)
    const [loading, setLoading] = useState(true)

    useEffect(() => {
        if (!enabled) {
            setLoading(false)
            return
        }

        let timer: NodeJS.Timeout
        let stopped = false

        const run = async () => {
            try {
                const result = await fetchFn()
                if (!stopped) setData(result)
                if (onUpdate && !stopped) onUpdate(result)

                if (shouldStop && shouldStop(result)) {
                    stopped = true
                } else {
                    timer = setTimeout(run, interval)
                }
            } catch (err) {
                console.error(err)
                if (!stopped) timer = setTimeout(run, interval)
            } finally {
                if (!stopped) setLoading(false)
            }
        }

        run()

        return () => {
            stopped = true
            clearTimeout(timer)
        }
    }, [interval, fetchFn, shouldStop, onUpdate, enabled])

    return { data, loading }
}
