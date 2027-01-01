export interface WireUiHooks {
  cache: any
  basePath?: string
  hook (hook: string, callback: CallableFunction): void,
  dispatchHook (hook: string): void
}
