export type Asset = {
  id: number;
  siteId: number;
  url: string;
  thumbUrl: string;
  previewUrl: string;
  title: string;
  alt: string | null;
  status: 0 | 1 | 2;
  /** Craft's alt translation key: sites with the same key share one alt value. */
  altKey: string;
};

export type MultiLanguageAsset = {
  [siteId: number]: Asset;
};

export type AssetsByAssetId = {
  [assetId: number]: MultiLanguageAsset;
};
